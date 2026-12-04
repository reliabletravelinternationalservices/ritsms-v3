<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\LogoutController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;


Route::domain(config('domain.admin'))->group(function () {
    Route::prefix('auth')->name('admin.auth.')->group(function () {
        Route::middleware(['ensureNotAuth'])->group(function () {
            // Admin Auth Routes
            Route::controller(LoginController::class)->group(function () {
                Route::get('/login', 'index')->name('login.index');
                Route::post('/login', 'store')->name('login.store');
            });
        });


        Route::middleware(['ensureAuth'])->group(function () {
            Route::delete('/logout', [LogoutController::class, 'logout'])->name('logout.delete');
        });
    });
});



// Route::get('register', [RegisteredUserController::class, 'create'])
//     ->name('register');


// Route::get('login', [AuthenticatedSessionController::class, 'create'])
//     ->name('login');

// Route::post('login', [AuthenticatedSessionController::class, 'store']);

// Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
//     ->name('password.request');

// Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
//     ->name('password.email');

// Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
//     ->name('password.reset');

// Route::post('reset-password', [NewPasswordController::class, 'store'])
//     ->name('password.store');

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
});
