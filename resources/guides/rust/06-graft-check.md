# Keep both apps in step with graft:check

Two repos can drift. `./app graft:check` compares them and fails, with a message saying what to do, when:

- **Ported PHP code changed.** Someone edited a `#[Ported]` method after Rust took it over. In production Rust serves it, so the edit would never run.
- **The apps disagree about what moved.** Rust serves a route, job or command that PHP doesn't mark `#[Ported(to: 'rust')]`, or PHP marks something Rust doesn't serve. Code ported only to Go doesn't count.
- **The apps read settings differently.** `APP_KEY`, the session driver, cookie, lifetime and serialization, the cache store and prefix, the queue connection or the Redis prefix differ, or the database is SQLite. These usually come from a PHP app's own `config/*.php`.
- **The embedded PHP lacks an extension** that a Composer package in the PHP app requires.

It reads the PHP side by booting the PHP app's config with the embedded PHP, so cached config counts.

```text
$ ./app graft:check
App\Http\Controllers\GuestbookController::store (app/Http/Controllers/GuestbookController.php:37-49)
changed in PHP after it was ported, and Rust serves it in production. Port the change to Rust,
then run `app graft:check --accept`.
```

When everything lines up:

```text
$ ./app graft:check
The Rust app and the PHP app agree (PHP 8.5.13, 4 pieces ported).
```

## Where it runs

- **In CI**, on every push to the Rust repo, including the ones the PHP repo's workflow makes when it moves `graft.lock`.
- **As the first deploy command**, so a release that would break stops before traffic moves.

`php artisan graft:status` in the PHP repo lists everything marked `#[Ported]`, so PHP developers can see what Rust serves without opening the Rust repo.
