<nav>
    <a href="/guestbook">Guestbook (PHP)</a><a href="/go/guestbook">Guestbook (Go)</a><a href="/account">Account (PHP)</a><a href="/go/account">Account (Go)</a>
    @auth
        <form method="POST" action="{{ route('logout', absolute: false) }}" style="display:inline">@csrf<button type="submit" class="link">Log out {{ auth()->user()->name }}</button></form>
    @else
        <a href="/login">Log in</a>
    @endauth
</nav>
@php($runtime = App\Support\Runtime::describe())
<p class="runtime {{ $runtime['mode'] }}">
    @if ($runtime['mode'] === 'octane')
        Laravel Octane worker: request #{{ $runtime['requests_in_process'] }} in this booted app ({{ $runtime['process_age_seconds'] }}s old)
    @else
        Classic mode: Laravel booted fresh for this request
    @endif
</p>
