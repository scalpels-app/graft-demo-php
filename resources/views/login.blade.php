<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in</title>
    <link rel="stylesheet" href="/css/strangler.css">
</head>
<body>
    @include('partials.nav')
    <h1>Log in <span class="badge php">Form rendered by Laravel (PHP)</span></h1>

    <form method="POST" action="/login" class="card">
        @csrf
        @if ($errors->any())
            <p class="errors">{{ $errors->first() }}</p>
        @endif
        <label>Email <input type="email" name="email" value="{{ old('email', 'test@example.com') }}" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <label class="inline"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button type="submit">Log in</button>
        <p class="muted">Demo user: <code>test@example.com</code> / <code>password</code>.</p>
    </form>
</body>
</html>
