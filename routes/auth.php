<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\Auth\ConfirmController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});
/*
 * The signed-in user's own account
 */
Route::middleware('auth')->group(function () {
    // Guided tours: a page's tour is finished once, per user.
    Route::post('tours/{tour}', TourController::class)->where('tour', '[a-z][a-z0-9-]{0,39}')->name('tours.complete');

    Route::post('impersonation/stop', [ImpersonationController::class, 'stop'])->name('impersonation.stop');
    Route::get('account', [AccountController::class, 'show'])->name('account');
    Route::get('account/confirm-password', [AccountController::class, 'confirmPassword'])->name('account.confirm-password');
    Route::put('account', [AccountController::class, 'update'])->name('account.update');
    Route::put('account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::delete('account', [AccountController::class, 'destroy'])->name('account.destroy');

    Route::get('account/social/{provider}', [AccountController::class, 'linkProvider'])
        ->whereIn('provider', SocialLoginController::PROVIDERS)
        ->name('account.social.link');
    Route::delete('account/social/{provider}', [AccountController::class, 'unlinkProvider'])
        ->whereIn('provider', SocialLoginController::PROVIDERS)
        ->name('account.social.unlink');
    Route::post('account/confirm/{provider}', [AccountController::class, 'confirmIdentity'])
        ->whereIn('provider', SocialLoginController::PROVIDERS)
        ->name('account.confirm');
    Route::delete('account/sessions/{session}', [AccountController::class, 'destroySession'])->name('account.sessions.destroy');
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
