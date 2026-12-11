<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Scalpels\Graft\Ported;

class GuestbookController extends Controller
{
    /**
     * Show the guestbook and count how often this session has viewed it.
     */
    public function index(Request $request): View
    {
        $request->session()->increment('views');

        // Shared with the Go page, through the same cache table...
        Cache::add('guestbook:views', 0, now()->addDay());

        return view('guestbook', [
            'totalViews' => Cache::increment('guestbook:views'),
            'pruned' => Cache::get('scheduler:sessions-pruned'),
            'entries' => Entry::query()->latest('id')->limit(20)->get(),
            'views' => $request->session()->get('views'),
            'name' => $request->session()->get('name'),
        ]);
    }

    /**
     * Store a new guestbook entry and remember the signer's name in the session.
     */
    #[Ported(to: ['go', 'rust'], at: 'handlers/guestbook/guestbook.go')]
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:500'],
        ]);

        Entry::create($validated);

        $request->session()->put('name', $validated['name']);

        return redirect()->route('guestbook')->with('status', 'Thanks for signing, '.$validated['name'].'!');
    }
}
