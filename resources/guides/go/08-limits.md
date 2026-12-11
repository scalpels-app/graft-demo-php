# Limits and what's next

Graft is young. What it doesn't cover yet:

- **Auth:** the `web` session guard on the `users` table. Sanctum tokens and other guards aren't translated.
- **Queues:** Go can't yet queue jobs for PHP's worker, and job chains and batches don't cross between the apps. `queue:restart` reaches only one side.
- **Cache:** no tagged cache and no Redis Cluster.
- **Octane routes** pick up PHP code changes only after a restart.
- **Crashes:** a segfault in a PHP extension takes down the whole process, Go routes included.
- **php-embed** releases are Linux arm64 only. Fork it for other platforms or extra extensions.

The same design works with Rust: a Laravel for Rust app with its own `graft.lock`, serving the same PHP app. Mark code `#[Ported(to: ['go', 'rust'])]` when both serve it.

The code is open: [graft-go](https://github.com/scalpels-app/graft-go), [graft-php](https://github.com/scalpels-app/graft-php), [graft-demo-go](https://github.com/scalpels-app/graft-demo-go) and [graft-demo-php](https://github.com/scalpels-app/graft-demo-php).
