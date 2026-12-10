<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account (PHP)</title>
    <link rel="stylesheet" href="/css/strangler.css">
</head>
<body>
    @include('partials.nav')
    <h1>Account <span class="badge php">Served by Laravel (PHP)</span></h1>

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    <div class="card">
        <dl>
            <dt>Name</dt><dd>{{ $user->name }}</dd>
            <dt>Email</dt><dd>{{ $user->email }}</dd>
            <dt>User ID</dt><dd>{{ $user->id }}</dd>
            <dt>Restored from</dt><dd>{{ $viaRemember ? 'remember-me cookie' : 'session' }}</dd>
            <dt>Session ID</dt><dd><code>{{ substr(session()->getId(), 0, 8) }}…</code></dd>
        </dl>
    </div>
</body>
</html>
