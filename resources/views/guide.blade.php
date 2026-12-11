<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Graft for {{ $guide->label() }}</title>
    <meta name="description" content="A walkthrough of Graft: serve parts of a Laravel PHP app from Laravel for {{ $guide->label() }}, and keep the rest in PHP.">
    <link rel="stylesheet" href="/css/guide.css">
    <script src="/js/served-by.js" defer></script>
</head>
<body>
    <header>
        <a href="{{ route('guide', absolute: false) }}" class="brand">Graft <span class="badge {{ $guide->runtime }}">for {{ $guide->label() }}</span></a>
        <span class="this-page">This page was served by <span data-served-by="{{ request()->getPathInfo() }}"></span></span>
    </header>
    <div class="layout">
        <nav class="pages" aria-label="Guide">
            <ol>
                @foreach ($pages as $slug => $pageTitle)
                    <li @class(['current' => $slug === $page])>
                        <a href="{{ $loop->first ? route('guide', absolute: false) : route('guide.page', $slug, absolute: false) }}" @if ($slug === $page) aria-current="page" @endif>{{ $pageTitle }}</a>
                    </li>
                @endforeach
            </ol>
            <p class="demo-links">
                The live demo:
                <a href="/guestbook">Guestbook</a> ·
                <a href="/{{ $guide->runtime }}/guestbook">{{ $guide->label() }} guestbook</a> ·
                <a href="/login">Log in</a>
            </p>
        </nav>
        <main>
            <article>
                <h1>{{ $title }}</h1>
                {!! $html !!}
            </article>
            <footer class="pager">
                @if ($previous)
                    <a href="{{ $previous === array_key_first($pages) ? route('guide', absolute: false) : route('guide.page', $previous, absolute: false) }}" rel="prev">← {{ $pages[$previous] }}</a>
                @endif
                @if ($next)
                    <a href="{{ route('guide.page', $next, absolute: false) }}" rel="next" class="next">{{ $pages[$next] }} →</a>
                @endif
            </footer>
        </main>
    </div>
</body>
</html>
