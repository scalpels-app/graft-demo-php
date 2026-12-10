# Graft demo: the PHP app

A small Laravel 13 app (a guestbook, login and an account page) that [graft-demo-go](https://github.com/scalpels-app/graft-demo-go) serves. It's an ordinary Laravel app: run it with `composer run dev`, Herd or Sail, and you never need Go.

Four pieces are marked `#[Ported]` from [scalpels/graft](https://github.com/scalpels-app/graft-php), because the Go app serves them in production:

| PHP | Served in Go by |
| --- | --- |
| `GuestbookController@store` (`POST /guestbook`) | `handlers/guestbook` |
| `LoginController@store` (`POST /login`) | `handlers/sessions` |
| `guestbook:stats` command | `commands/guestbook_stats.go` |
| `ThankSigner` job | `jobs/thank_signer.go` |

Here they still run in PHP. Inside the Go app, `ThankSigner` goes to Go's queue and PHP's schedule skips `guestbook:stats`. `php artisan graft:status` lists them.

`.github/workflows/graft.yml` locks every push to `main` in the Go app's `graft.lock`, which deploys the pair. Use PostgreSQL or MySQL: SQLite can't be shared with the Go app in one process.
