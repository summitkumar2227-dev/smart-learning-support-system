<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', fn () => redirect()->route('login')->with('status', 'Registration is closed. Please use the ID and password issued by the school.'))
        ->name('register');

    Route::post('register', fn () => redirect()->route('login')->with('status', 'Registration is closed. Please use the ID and password issued by the school.'));

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::get('login/{role}', [AuthenticatedSessionController::class, 'createForRole'])
        ->whereIn('role', ['student', 'teacher', 'admin'])
        ->name('login.role');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', fn () => redirect()->route('login')->with('status', 'Password recovery is handled by the school admin.'))
        ->name('password.request');

    Route::post('forgot-password', fn () => redirect()->route('login')->with('status', 'Password recovery is handled by the school admin.'))
        ->name('password.email');

    Route::get('reset-password/{token}', fn () => redirect()->route('login')->with('status', 'Password recovery is handled by the school admin.'))
        ->name('password.reset');

    Route::post('reset-password', fn () => redirect()->route('login')->with('status', 'Password recovery is handled by the school admin.'))
        ->name('password.store');
});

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

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
