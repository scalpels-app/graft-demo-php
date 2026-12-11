<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\GuestbookController;
use App\Http\Controllers\GuideController;
use Illuminate\Support\Facades\Route;

// The user's guide for the runtime this subdomain belongs to (App\Support\Guide).
Route::get('/', [GuideController::class, 'show'])->name('guide');
Route::get('/guide/{page}', [GuideController::class, 'show'])->name('guide.page');

Route::get('/guestbook', [GuestbookController::class, 'index'])->name('guestbook');
Route::post('/guestbook', [GuestbookController::class, 'store'])->name('guestbook.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'show'])->name('account');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::get('/runtime', fn () => response()->json(App\Support\Runtime::describe()));
