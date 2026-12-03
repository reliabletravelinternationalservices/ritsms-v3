<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\Auth\LoginController;
use App\Http\Controllers\Client\Auth\LogoutController;
use App\Http\Controllers\Client\Auth\SignupController;

Route::domain(config('domain.public'))->group(function () {
    // 
    Route::prefix('auth')->name('client.auth.')->group(function () {
        Route::middleware(['ensureNotAuthClient'])->group(function () {
            // LOGIN PAGES
            Route::controller(LoginController::class)->group(function () {
                Route::get('/login', 'index')->name('login.index');
                Route::post('/login', 'store')->name('login.store');
            });

            // SIGNUP PAGES
            Route::controller(SignupController::class)->group(function () {
                Route::get('/signup', 'index')->name('signup.index');
                Route::post('/signup', 'store')->name('signup.store');
            });
        });

        Route::middleware(['ensureAuthClient'])->group(function () {
            // LOGOUT
            Route::get('/logout', [LogoutController::class, 'logout'])->name('logout.store');
        });
    });
});
