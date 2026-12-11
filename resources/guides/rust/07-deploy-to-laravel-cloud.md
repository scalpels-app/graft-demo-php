# Deploy to Laravel Cloud

This site runs on Laravel Cloud as an ordinary Laravel for Rust app. No Docker.

## The release flow

1. A PHP developer pushes to the PHP repo's `main`, as always.
2. The PHP repo's Graft workflow writes that commit into the Rust repo's `graft.lock`.
3. The Rust repo's CI builds the pair, runs `graft:check`, clippy and the tests, then calls Cloud's deploy hook.
4. Cloud builds and deploys. A rollback in Cloud rolls back both apps, because the PHP commit is part of the Rust commit.

## Cloud settings

| Setting | Value |
| --- | --- |
| Build command | `./cloud-build.sh` |
| Start command | `./app` |
| Deploy command | `./app graft:check && ./app artisan migrate --force` |
| Push to deploy | Off. Turn on the deploy hook and store it as the Rust repo's `LARAVEL_CLOUD_DEPLOY_HOOK` secret |
| Resources | a Postgres or MySQL database, and a Valkey cache |
| Background processes | `./app queue:work` (Rust's jobs) and `./app artisan queue:work` (PHP's) |
| Scheduler | On |
| Variables | `SESSION_DRIVER=redis`, `CACHE_STORE=redis`, `QUEUE_CONNECTION=redis`, `REDIS_CACHE_DB=0` |

`cloud-build.sh` downloads the pinned php-embed release, builds the Rust binary in release mode with PHP linked in, fetches the locked PHP commit, installs its Composer and npm dependencies with the embedded PHP, and caches the `#[Ported]` list. PHP's migrations still own the schema.

## The PHP repo's workflow

Copy [`stubs/graft.yml`](https://github.com/scalpels-app/graft-php/blob/main/stubs/graft.yml) from graft-php to `.github/workflows/graft.yml` in the PHP repo, then set:

- the repository variable `GRAFT_APPS` to the Rust repo, such as `acme/shop-rust` (space-separated, when a Go app serves the same PHP app too);
- the secret `GRAFT_TOKEN` to a fine-grained token with Contents read and write on those repos only.

That one file is the only thing Graft adds to the PHP repo besides the Composer package.

## Private PHP repos

Cloud's build token can read repos in the same GitHub account as the Rust repo. For one in another account, store a fine-grained read token as the Cloud secret `GRAFT_GITHUB_TOKEN`.

## Moving an existing Cloud app

Attach the PHP app's database and cache to the Rust app, set the PHP app's `APP_KEY`, and move the domain. Keep the old app for a week as a fallback.
