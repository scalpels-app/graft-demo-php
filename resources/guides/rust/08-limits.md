# Limits and what's next

Graft for Rust is young. What it doesn't cover yet:

- **Auth:** the `web` session guard on a `users` table with integer IDs. Sanctum tokens and other guards aren't translated.
- **Sessions on Redis:** logging out other devices after a password change relies on the password hash check, since Laravel's Redis sessions have no index by user.
- **Queues:** Rust can't yet queue jobs for PHP's worker, and job chains and batches don't cross between the apps. `queue:restart` reaches only one side.
- **Cache:** no tagged cache and no Redis Cluster.
- **Octane routes** pick up PHP code changes only after a restart.
- **Crashes:** a segfault in a PHP extension takes down the whole process, Rust routes included.
- **php-embed** releases are Linux arm64 only. Fork it for other platforms or extra extensions.
- **Redis client:** Graft defaults `REDIS_CLIENT` to `predis`, so the PHP app needs `predis/predis`, or set `REDIS_CLIENT=phpredis` to use the phpredis extension php-embed includes.

The same PHP app is served by a Go app too, at [graft-go.scalpels.app](https://graft-go.scalpels.app). Mark code `#[Ported(to: ['go', 'rust'])]` when both serve it; each app checks and acts on only its own entries.

The code is open: [graft-rust](https://github.com/scalpels-app/graft-rust), [graft-php](https://github.com/scalpels-app/graft-php) and [graft-demo-php](https://github.com/scalpels-app/graft-demo-php).
