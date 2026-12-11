# Set up the Rust app

You need a Laravel PHP app on PHP 8.4 or later, using PostgreSQL or MySQL. SQLite can't be shared: two SQLite libraries in one process corrupt each other's files.

## 1. Copy the Rust app

Create a new repo from [graft-rust](https://github.com/scalpels-app/graft-rust) next to your PHP repo, such as `acme/shop-rust`. Keep `crates/`, `src/main.rs`, `src/app.rs`, `src/routes/php.rs` and the scripts. Delete the demo's handlers, jobs and commands as you replace them.

The wiring is three lines in an ordinary Laravel for Rust app:

```rust
// src/main.rs: shares settings with PHP, and runs `app artisan …` with the embedded PHP
if let Some(code) = graft::boot() { return code; }

// src/app.rs: drivers in PHP's formats, the PHP schedule, graft:check
providers.add(graft::Graft::new().job::<ThankSigner>());
web.prepend(graft::remember::remember_cookie);
```

## 2. Point graft.lock at your PHP repo

```toml
# graft.lock
repository = "https://github.com/acme/shop"
branch     = "main"
commit     = "0000000000000000000000000000000000000000"
```

Then lock the branch head and fetch it:

```sh
./graft.sh update
```

The PHP app now sits in `.php-app/` (gitignored), at exactly the locked commit. Because that commit is part of a Rust commit, rolling back the Rust app rolls back both. For a private PHP repo, put a token that can read it in `GRAFT_GITHUB_TOKEN`.

## 3. Install the PHP package

In the PHP repo, once:

```sh
composer require scalpels/graft
```

It does nothing until the app runs inside Rust. Your PHP team won't notice it.

## 4. Build and run

```sh
./build.sh                       # downloads PHP, links it in, fetches .php-app
(cd .php-app && ../.php/bin/php ../.php/composer.phar install)
cp .env.example .env             # same APP_KEY and database as the PHP app's .env
./app artisan migrate
PORT=8000 ./run.sh
```

`./app artisan <command>` runs any PHP artisan command with the embedded PHP, so the Rust binary is the only CLI you need. php-embed releases are built for Linux arm64 (Laravel Cloud); on another machine, build one with php-embed's `build.sh` and pass `PHP_EMBED_ARCHIVE=/path/to/archive.tar.gz`.

## Working on both at once

`./graft.sh use ../shop` serves your local PHP working copy instead of the locked commit, so you can try unmerged PHP work with the Rust app. Delete the `.php-app` link and run `./graft.sh fetch` to go back.
