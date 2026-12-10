<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Show the signed-in user's account.
     */
    public function show(Request $request): View
    {
        return view('account', [
            'user' => $request->user(),
            'viaRemember' => auth()->viaRemember(),
        ]);
    }
}
