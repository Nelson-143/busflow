<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomUserController;
use App\Http\Controllers\Admin\SystemHealthController;
use App\Http\Controllers\Admin\WebsiteLeadController;
// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\CRUD.
// Routes you generate using Backpack\Generators will be placed here.

Route::group([
    'prefix' => config('backpack.base.route_prefix'), // Will use 'chiefs/onebyone'
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),

    'namespace' => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
    Route::crud('admin', 'AdminCrudController');
    Route::get('tenants', 'TenantCrudController@plainIndex')->name('admin.tenants.index');
    Route::get('tenant', 'TenantCrudController@plainIndex')->name('admin.tenant.index');
    Route::crud('tenant', 'TenantCrudController');
    Route::get('plans', 'SubscriptionPlanCrudController@plainIndex')->name('admin.plans.index');
    Route::crud('subscription-plan', 'SubscriptionPlanCrudController');
    Route::get('subscription-payments', 'SubscriptionPaymentCrudController@plainIndex')->name('admin.subscription-payments.index');
    Route::get('subscription-payments/{payment}/review', 'SubscriptionPaymentCrudController@plainShow')->name('admin.subscription-payments.review');
    Route::get('subscription-payment', 'SubscriptionPaymentCrudController@plainIndex')->name('admin.subscription-payment.index');
    Route::get('subscription-payment/{payment}/review', 'SubscriptionPaymentCrudController@plainShow')->name('admin.subscription-payment.review');
    Route::get('subscription-payment/{payment}/proof', 'SubscriptionPaymentCrudController@proof')->name('admin.subscription-payment.proof');
    Route::post('subscription-payment/{payment}/approve', 'SubscriptionPaymentCrudController@approve')->name('admin.subscription-payment.approve');
    Route::crud('subscription-payment', 'SubscriptionPaymentCrudController');
    Route::post('toggle-maintenance', '\App\Http\Controllers\MaintenanceController@toggle')
    ->name('backpack.toggle-maintenance');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('admin/clear-cache', [DashboardController::class, 'clearCache'])->name('admin.clear.cache');
Route::get('system-health', [SystemHealthController::class, 'overview'])->name('admin.system-health.overview');
Route::get('system-health/redis', [SystemHealthController::class, 'redis'])->name('admin.system-health.redis');
Route::get('system-health/failed-jobs', [SystemHealthController::class, 'failedJobs'])->name('admin.system-health.failed-jobs');
Route::post('system-health/failed-jobs/{id}/retry', [SystemHealthController::class, 'retryFailedJob'])->name('admin.system-health.failed-jobs.retry');
Route::delete('system-health/failed-jobs/{id}', [SystemHealthController::class, 'deleteFailedJob'])->name('admin.system-health.failed-jobs.delete');
Route::get('system-health/cleanup', [SystemHealthController::class, 'cleanup'])->name('admin.system-health.cleanup');
Route::post('system-health/cleanup/{table?}', [SystemHealthController::class, 'runCleanup'])->name('admin.system-health.cleanup.run');
Route::get('system-health/index-health', [SystemHealthController::class, 'indexHealth'])->name('admin.system-health.index-health');

Route::get('website-leads', [WebsiteLeadController::class, 'index'])->name('admin.website-leads.index');
Route::get('website-leads/create', [WebsiteLeadController::class, 'create'])->name('admin.website-leads.create');
Route::post('website-leads', [WebsiteLeadController::class, 'store'])->name('admin.website-leads.store');
Route::get('website-leads/{lead}', [WebsiteLeadController::class, 'show'])->name('admin.website-leads.show');
Route::put('website-leads/{lead}', [WebsiteLeadController::class, 'update'])->name('admin.website-leads.update');
Route::patch('website-leads/{lead}/status', [WebsiteLeadController::class, 'status'])->name('admin.website-leads.status');

    // Custom user routes
Route::get('custom-users', [CustomUserController::class, 'index']);
Route::get('custom-users/create', [CustomUserController::class, 'create'])->name('admin.custom-users.create');
Route::post('custom-users', [CustomUserController::class, 'store'])->name('admin.custom-users.store');
Route::get('custom-users/{uuid}', [CustomUserController::class, 'show']);
Route::put('custom-users/{id}/subscription', [CustomUserController::class, 'updateSubscription'])->name('admin.custom-users.subscription');
Route::patch('custom-users/{id}/toggle-access', [CustomUserController::class, 'toggleAccess'])->name('admin.custom-users.toggle-access');
Route::post('custom-users/{id}/resend-invitation', [CustomUserController::class, 'resendInvitation'])->name('admin.custom-users.resend-invitation');
}); // this should be the absolute last line of this file



/**
 * DO NOT ADD ANYTHING HERE.
 */
