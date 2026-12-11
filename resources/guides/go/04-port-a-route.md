# Port a route

This is how `POST /guestbook` moved to Go. The same steps work for any route.

## 1. Write the handler in Go

```go
// handlers/guestbook/guestbook.go
func Store(r *web.Request) *web.Response {
	form, err := r.Validate[NewEntry]()
	// ... create the entry, remember the name in the session ...
	return web.Redirect("/guestbook").With("status", "Thanks for signing, "+form.Name+"!")
}
```

The session, flash message and validation errors are written in Laravel's format, so the PHP page that renders next shows them as if PHP had handled the post.

## 2. Register it

```go
// routes/web.go
route.Post("/guestbook", guestbook.Store)
```

It's more specific than the PHP wildcard in `routes/php.go`, so it wins at once. `GET /guestbook` still reaches PHP: Go claims one method on one path, nothing more.

## 3. Mark the PHP code

In the PHP repo:

```php
use Scalpels\Graft\Ported;

#[Ported(to: 'go', at: 'handlers/guestbook/guestbook.go')]
public function store(Request $request): RedirectResponse
```

The method keeps working in PHP, so local development and tests don't change. In production, if a request ever reaches it inside the Go app, Laravel logs `Graft: ported code ran in PHP` with the route, which usually means a Go route is missing.

## 4. Record the port

Once the Go handler matches the PHP method:

```sh
./app graft:check --accept
```

That stores a hash of the PHP method in `graft.lock`. From now on, if someone changes that method in PHP, `graft:check` fails and tells them the change has to be ported to Go too. Without it, their fix would never run.

## Rolling back

Delete the Go route. PHP serves the path again on the next deploy. Remove `#[Ported]` and run `graft:check --accept`.
