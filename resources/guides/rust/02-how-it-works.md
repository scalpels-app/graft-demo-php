# How a request finds Rust or PHP

The Rust app owns the HTTP port. It embeds PHP through `php-sapi`, a small crate that does for Rust what [FrankenPHP](https://frankenphp.dev) does for Go: it links a thread-safe PHP into the binary and talks to it through PHP's SAPI. There is one process and no php-fpm.

1. A request arrives at Laravel for Rust's router.
2. If a Rust route matches, Rust answers. Rust routes are the most specific, so they always win.
3. Otherwise a wildcard route hands the request to PHP, which runs `public/index.php` on one of a pool of PHP threads, as it would behind nginx.

Try it. Each badge below is fetched live from this site:

| URL | Answered by |
| --- | --- |
| `GET /guestbook` | <span data-served-by="/guestbook"></span> |
| `GET /rust/guestbook` | <span data-served-by="/rust/guestbook"></span> |
| `GET /login` | <span data-served-by="/login"></span> |
| `GET /runtime` | <span data-served-by="/runtime"></span> |

`php` means Laravel booted fresh for the request, like php-fpm. `php-octane` means a [Laravel Octane](https://laravel.com/docs/octane) worker answered. `php-sapi` runs Octane's own `frankenphp-worker.php` unchanged, by providing the same `frankenphp_handle_request()` function FrankenPHP does. Routes opt in one at a time once their code is Octane-safe.

## What the two apps share

Sign the [guestbook](/guestbook): the form posts to Rust, Rust saves the row, queues a thank-you job and flashes a message, and PHP renders that message on the next page. [Log in](/login) as `test@example.com` with password `password`: Rust checks the password, and both the [PHP account page](/account) and the [Rust one](/rust/account) show the same user and session.

That works because the Rust side reads and writes Laravel's formats:

- **Sessions and logins** in Laravel's `sessions` table or Redis, including flash data, validation errors, old input, the intended URL and remember-me cookies.
- **Cache** in Laravel's `cache` table or Redis, with values translated to and from PHP's `serialize()`. Locks and increments work across both apps.
- **Queues** in Laravel's `jobs` table or Redis. Rust runs jobs PHP dispatched, and failures land in `failed_jobs`, where `artisan queue:failed` sees them.

Both apps read one set of environment variables, so `APP_KEY`, the database and Redis line up without copying anything.
