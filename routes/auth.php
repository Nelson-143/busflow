<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\UserInvitationController;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\RoleController;
use App\Http\Controllers\TeamController;
use app\Http\Controllers\TeamLogsController;
Route::middleware('guest')->group(function () {
    // Registration routes
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    // Login routes
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login');

    // Forgot password routes
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    // Reset password routes
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Email verification routes
Route::middleware('auth')->group(function () {
    Route::get('email/verify', [EmailVerificationController::class, 'showVerificationForm'])->name('verification.notice');
    Route::post('email/verification-notification', [EmailVerificationController::class, 'resendVerification'])->name('verification.send');

    Route::post('email/verification/resend', [EmailVerificationController::class, 'resendVerification'])->name('verification.resend');
    Route::post('/send-verification', [EmailVerificationController::class, 'sendVerification']);
});
Route::get('email/verify/{token}', [EmailVerificationController::class, 'verify'])->name('verification.verify');
Route::get('invitation/{token}/setup', [UserInvitationController::class, 'show'])->name('invitation.setup');
Route::post('invitation/setup', [UserInvitationController::class, 'accept'])->name('invitation.accept');

// Onboarding route (accessible only after registration)
Route::middleware('auth')->group(function () {
    Route::get('onboarding', [RegisteredUserController::class, 'onboarding'])->name('onboarding.welcome');
    Route::post('onboarding', [RegisteredUserController::class, 'completeOnboarding'])->name('onboarding.complete');
});
Route::middleware('auth')->group(function () {
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});



Route::middleware(['auth',])->group(function () {
    Route::get('/team', [TeamController::class, 'index'])->name('admin.team.index');
    Route::post('/team/storeOrUpdate', [TeamController::class, 'storeOrUpdate'])->name('admin.team.storeOrUpdate');
    Route::delete('/team/{user}', [TeamController::class, 'destroy'])->name('admin.team.destroy');


    Route::get('/TeamLogs', [TeamLogsController::class, 'showTeamLogs'])->name('admin.team.logs.show');
});

/*
Route::group(['middleware' => ['role:SuperAdmin']], function () {
    Route::get('/admin', [AdminController::class, 'index']);
});
*/
