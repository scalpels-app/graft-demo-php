# How a request finds Go or PHP

The Go app owns the HTTP port. It embeds PHP through [FrankenPHP](https://frankenphp.dev), so there is one process and no php-fpm.

1. A request arrives at Laravel for Go's router.
2. If a Go route matches, Go answers. Go routes are the most specific, so they always win.
3. Otherwise a wildcard route hands the request to PHP, which runs `public/index.php` as it would behind nginx.

Try it. Each badge below is fetched live from this site:

| URL | Answered by |
| --- | --- |
| `GET /guestbook` | <span data-served-by="/guestbook"></span> |
| `GET /go/guestbook` | <span data-served-by="/go/guestbook"></span> |
| `GET /login` | <span data-served-by="/login"></span> |
| `GET /runtime` | <span data-served-by="/runtime"></span> |

`php` means Laravel booted fresh for the request, like php-fpm. `php-octane` means a [Laravel Octane](https://laravel.com/docs/octane) worker answered: routes opt in one at a time once their code is Octane-safe.

## What the two apps share

Sign the [guestbook](/guestbook): the form posts to Go, Go saves the row and flashes a message, and PHP renders that message on the next page. [Log in](/login) as `test@example.com` with password `password`: Go checks the password, and both the [PHP account page](/account) and the [Go one](/go/account) show the same user and session.

That works because the Go side reads and writes Laravel's formats:

- **Sessions and logins** in Laravel's `sessions` table or Redis, including flash data, errors, old input and remember-me cookies.
- **Cache** in Laravel's `cache` table or Redis, with values translated to and from PHP's `serialize()`. Locks and increments work across both apps.
- **Queues** in Laravel's `jobs` table or Redis. Go runs jobs PHP dispatched, and failures land in `failed_jobs`, where `artisan queue:failed` sees them.

Both apps read one set of environment variables, so `APP_KEY`, the database and Redis line up without copying anything.
