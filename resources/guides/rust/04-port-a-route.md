# Port a route

This is how `POST /guestbook` moved to Rust. The same steps work for any route.

## 1. Write the handler in Rust

```rust
// src/http/handlers/guestbook.rs
pub async fn store(session: Session, Valid(form): Valid<NewEntry>) -> laravel::Result<Redirect> {
    let entry = create!(Entry { ..form }).await?;
    session.put("name", &entry.name);
    ThankSigner { entry: entry.clone() }.dispatch().await?;

    Ok(Redirect::to("/guestbook").with("status", format!("Thanks for signing, {}!", entry.name)))
}
```

The session, flash message and validation errors are written in Laravel's format, so the PHP page that renders next shows them as if PHP had handled the post. Laravel for Rust checks the same CSRF token PHP put in the form.

## 2. Register it

```rust
// src/routes/web.rs
route.post("/guestbook", guestbook::store);
```

It's more specific than the PHP wildcard in `src/routes/php.rs`, so it wins at once. One rule to know: when Rust claims one method of a path, the router answers the path's other methods with 405. So `src/routes/php.rs` registers PHP for `GET /guestbook` explicitly:

```rust
// src/routes/php.rs
route.get("/guestbook", php::octane);
route.any("/{*path}", php::classic);
```

## 3. Mark the PHP code

In the PHP repo:

```php
use Scalpels\Graft\Ported;

#[Ported(to: 'rust', at: 'src/http/handlers/guestbook.rs')]
public function store(Request $request): RedirectResponse
```

When both a Go and a Rust app serve the PHP app, list both: `to: ['go', 'rust']`. The method keeps working in PHP, so local development and tests don't change. In production, if a request ever reaches it inside the Rust app, Laravel logs `Graft: ported code ran in PHP` with the route, which usually means a Rust route is missing.

## 4. Record the port

Once the Rust handler matches the PHP method:

```sh
./app graft:check --accept
```

That stores a hash of the PHP method in `graft.lock`. From now on, if someone changes that method in PHP, `graft:check` fails and tells them the change has to be ported to Rust too. Without it, their fix would never run.

## Rolling back

Delete the Rust route. PHP serves the path again on the next deploy. Remove `'rust'` from `#[Ported]` and run `graft:check --accept`.
