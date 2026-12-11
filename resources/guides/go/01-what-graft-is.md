# What Graft is

Graft lets a [Laravel for Go](https://github.com/laravel/go-framework) app serve a few routes, jobs and commands of your Laravel PHP app, while PHP keeps serving everything else. Both run in one process, share one database, one session and one login, and your PHP team keeps working exactly as it does today.

This site is the demo. Its pages come from a Laravel PHP app, and a Go app sits in front of it. The badge at the top of every page says which one answered: this page was served by <span data-served-by="/"></span>, while the guestbook form posts to <span data-served-by="/go/guestbook"></span>.

## Why not a rewrite

Most teams don't want to rewrite a working Laravel app. They want one hot endpoint faster, two jobs cheaper, a command that finishes before the next one starts. PHP stays better for fast iteration on everything else.

Graft is built for that:

- **The PHP app stays in its own repo, unchanged.** The Go app pins it by commit in a file called `graft.lock`.
- **PHP developers never install Go.** Locally, every ported piece still runs in PHP, so their app is complete.
- **One attribute marks what moved.** `#[Ported]` on a class or method tells PHP developers, and the Go app's checks, that Go now serves it in production.
- **A check stops bad releases.** `graft:check` fails when someone edits ported PHP code, or when the two apps read their settings differently.

## The pieces

| Repo | What it is |
| --- | --- |
| [graft-go](https://github.com/scalpels-app/graft-go) | The Go module: embeds PHP, translates sessions, cache and queues, and adds `graft:check` |
| [graft-php](https://github.com/scalpels-app/graft-php) | The Composer package `scalpels/graft`: `#[Ported]`, job and schedule handover |
| [graft-demo-php](https://github.com/scalpels-app/graft-demo-php) | The Laravel app behind this site |
| [graft-demo-go](https://github.com/scalpels-app/graft-demo-go) | The Go app serving this site. Copy it to start your own |
| [php-embed](https://github.com/laravel-recipes/php-embed) | Prebuilt, thread-safe PHP that the Go binary links in |

The next page shows how a request finds its way to Go or PHP.
