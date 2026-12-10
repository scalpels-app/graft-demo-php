<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guestbook (PHP)</title>
    <link rel="stylesheet" href="/css/strangler.css">
</head>
<body>
    @include('partials.nav')
    <h1>Guestbook <span class="badge php">Served by Laravel (PHP)</span></h1>

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    <div class="card">
        <dl>
            <dt>Runtime</dt><dd>Laravel {{ app()->version() }} on PHP {{ PHP_VERSION }}, SAPI <code>{{ php_sapi_name() }}</code></dd>
            <dt>Session views</dt><dd>{{ $views }} (in Laravel PHP's session, shared with Go)</dd>
            <dt>Guestbook views</dt><dd>{{ $totalViews }} (PHP and Go pages, counted in the shared cache)</dd>
            <dt>Sessions pruned</dt><dd>@if ($pruned) {{ $pruned['deleted'] }} at {{ $pruned['at'] }} (written to the cache by Go's scheduler) @else not yet @endif</dd>
            <dt>Logged in as</dt><dd>{{ auth()->user()?->email ?? 'guest' }}</dd>
            <dt>Signed as</dt><dd>{{ $name ?? 'nobody yet' }}</dd>
        </dl>
    </div>

    <form method="POST" action="{{ route('guestbook.store', absolute: false) }}" class="card">
        @csrf
        @if ($errors->any())
            <p class="errors">{{ $errors->first() }}</p>
        @endif
        <label>Name <input name="name" value="{{ old('name', $name) }}" required maxlength="255"></label>
        <label>Message <textarea name="message" rows="2" required maxlength="500">{{ old('message') }}</textarea></label>
        <button type="submit">Sign the guestbook</button>
    </form>

    <h2>Latest entries</h2>
    <ul class="entries">
        @forelse ($entries as $entry)
            <li><strong>{{ $entry->name }}</strong>: {{ $entry->message }} <small>{{ $entry->created_at->diffForHumans() }}</small>@if ($entry->thanked_at) <span class="thanked {{ $entry->thanked_by }}">thanked by {{ $entry->thanked_by === 'go' ? 'Go job' : 'PHP job' }}</span>@endif</li>
        @empty
            <li class="muted">No entries yet.</li>
        @endforelse
    </ul>
</body>
</html>
