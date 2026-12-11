# What Graft is

Graft lets a [Laravel for Rust](https://github.com/laravel/rust-framework) app serve a few routes, jobs and commands of your Laravel PHP app, while PHP keeps serving everything else. Both run in one process, share one database, one session and one login, and your PHP team keeps working exactly as it does today.

This site is the demo. Its pages come from a Laravel PHP app, and a Rust app sits in front of it. The badge at the top of every page says which one answered: this page was served by <span data-served-by="/"></span>, while the Rust guestbook is served by <span data-served-by="/rust/guestbook"></span>.

## Why not a rewrite

Most teams don't want to rewrite a working Laravel app. They want one hot endpoint faster, a job that uses less memory, a command that finishes before the next one starts. PHP stays better for fast iteration on everything else.

Graft is built for that:

- **The PHP app stays in its own repo, unchanged.** The Rust app pins it by commit in a file called `graft.lock`.
- **PHP developers never install Rust.** Locally, every ported piece still runs in PHP, so their app is complete.
- **One attribute marks what moved.** `#[Ported(to: 'rust')]` on a class or method tells PHP developers, and the Rust app's checks, that Rust now serves it in production.
- **A check stops bad releases.** `graft:check` fails when someone edits ported PHP code, or when the two apps read their settings differently.
- **The framework stays stock.** Everything is a layer on Laravel for Rust's public extension points, so you upgrade `laravel-rust` like any other app.

## The pieces

| Repo | What it is |
| --- | --- |
| [graft-rust](https://github.com/scalpels-app/graft-rust) | The Rust app serving this site, plus two crates: `php-sapi` (FrankenPHP for Rust) and `graft` (the compatibility layer). Copy it to start your own |
| [graft-php](https://github.com/scalpels-app/graft-php) | The Composer package `scalpels/graft`: `#[Ported]`, job and schedule handover |
| [graft-demo-php](https://github.com/scalpels-app/graft-demo-php) | The Laravel app behind this site |
| [php-embed](https://github.com/laravel-recipes/php-embed) | Prebuilt, thread-safe PHP that the Rust binary links in |

The same PHP app is also served by a Go app at [graft-go.scalpels.app](https://graft-go.scalpels.app). The next page shows how a request finds its way to Rust or PHP.
