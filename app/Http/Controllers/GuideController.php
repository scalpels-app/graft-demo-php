<?php

namespace App\Http\Controllers;

use App\Support\Guide;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    /**
     * Show a page of the guide for this subdomain; the first page by default.
     */
    public function show(Request $request, ?string $page = null): View
    {
        $guide = Guide::for($request);
        $pages = $guide->pages();
        $page ??= array_key_first($pages);
        abort_unless($page !== null && $guide->exists($page), 404);

        $slugs = array_keys($pages);
        $at = array_search($page, $slugs, true);

        return view('guide', [
            'guide' => $guide,
            'pages' => $pages,
            'page' => $page,
            'title' => $guide->title($page),
            'html' => $guide->html($page),
            'previous' => $slugs[$at - 1] ?? null,
            'next' => $slugs[$at + 1] ?? null,
        ]);
    }
}
