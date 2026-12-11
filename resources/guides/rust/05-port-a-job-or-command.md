# Port a job, a command or a scheduled task

## Jobs

Write the job in Rust and claim the PHP class by name. Its fields take the PHP job's property names, and Eloquent models arrive as Rust models, loaded fresh by ID:

```rust
// src/jobs/thank_signer.rs
#[derive(Queueable)]
pub struct ThankSigner {
    pub entry: Entry,
}

#[job(name = "App\\Jobs\\ThankSigner")]
impl ThankSigner {
    async fn handle(self) -> laravel::Result<()> { /* ... */ }
}
```

Register it with Graft, so `graft:check` can compare it with PHP: `graft::Graft::new().job::<ThankSigner>()`. Then mark the PHP class:

```php
#[Ported(to: 'rust', at: 'src/jobs/thank_signer.rs')]
class ThankSigner implements ShouldQueue
```

PHP keeps dispatching it as usual. Inside the Rust app, `scalpels/graft` sends marked jobs to the `rust` queue, which only Rust's worker (`./app queue:work`) takes. PHP's worker (`./app artisan queue:work`) keeps everything else, including jobs ported only to Go. Locally, without Rust, the job runs in PHP. You never write `Queue::route` by hand.

Failures go to `failed_jobs`, so `./app artisan queue:failed` and `queue:retry` work as before.

## Commands

Port the command with `#[command("guestbook:stats")]` anywhere in the app crate, and mark the PHP class `#[Ported(to: 'rust')]`. `./app guestbook:stats` now runs Rust's version; `./app artisan guestbook:stats` still runs PHP's.

## The schedule

Rust's scheduler owns cron. `src/console/mod.rs` holds Rust's tasks, and Graft adds one task that runs PHP's own schedule:

```rust
schedule.command("guestbook:stats").hourly();   // ported
// added by graft::Graft:
// schedule.command("artisan schedule:run").every_minute().name("php schedule");
```

`routes/console.php` doesn't change. Inside the Rust app, PHP's scheduler skips commands marked `#[Ported(to: 'rust')]`, so `guestbook:stats` runs once, in Rust. Remove PHP's own `schedule:run` cron entry: `./app schedule:work` replaces it.

`./app schedule:list` shows Rust's schedule and `./app artisan schedule:list` shows PHP's.
