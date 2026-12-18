<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentification Google OAuth uniquement
|--------------------------------------------------------------------------
| Toute connexion/inscription passe par Google OAuth.
| Les routes email/password ont été supprimées volontairement.
*/

Route::middleware('guest')->group(function () {
    Route::get('login', function () {
        return view('auth.login');
    })->name('login');

    // Redirection vers Google
    Route::get('auth/google/redirect', [GoogleController::class, 'redirect'])
        ->name('google.redirect');

    // Callback après authentification Google
    Route::get('auth/google/callback', [GoogleController::class, 'callback'])
        ->name('google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
