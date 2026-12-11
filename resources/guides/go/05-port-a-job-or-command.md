# Port a job, a command or a scheduled task

## Jobs

Write the job in Go and claim the PHP class by name. Its fields take the PHP job's property names, and Eloquent models arrive as Go models:

```go
// jobs/thank_signer.go
type ThankSigner struct {
	Entry models.Entry `json:"entry" queue:"model"`
}

func (ThankSigner) JobName() string { return `App\Jobs\ThankSigner` }
```

Then mark the PHP class:

```php
#[Ported(to: 'go', at: 'jobs/thank_signer.go')]
class ThankSigner implements ShouldQueue
```

PHP keeps dispatching it as usual. Inside the Go app, `scalpels/graft` sends marked jobs to the `go` queue, which only Go's worker (`./app queue:work`) takes. PHP's worker (`./app artisan queue:work`) keeps everything else. Locally, without Go, the job runs in PHP. You never write `Queue::route` by hand.

Failures go to `failed_jobs`, so `./app artisan queue:failed` and `queue:retry` work as before.

## Commands

Port the command to `commands/`, register it in `commands.All`, and mark the PHP class `#[Ported]`. `./app guestbook:stats` now runs Go's version; `./app artisan guestbook:stats` still runs PHP's.

## The schedule

Go's scheduler owns cron. `commands/schedule.go` holds Go's tasks and one task that runs PHP's own schedule:

```go
s.Command("guestbook:stats").Hourly()                                   // ported
s.Command("artisan schedule:run").EveryMinute().Name("php schedule")    // everything else
```

`routes/console.php` doesn't change. Inside the Go app, PHP's scheduler skips commands marked `#[Ported]`, so `guestbook:stats` runs once, in Go. Remove PHP's own `schedule:run` cron entry: `./app schedule:work` replaces it.

`./app schedule:list` shows Go's schedule and `./app artisan schedule:list` shows PHP's.
