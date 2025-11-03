<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserManagementController;

Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/kyc', [UserManagementController::class, 'updateKyc'])->name('users.kyc');
    Route::post('/users/{user}/role', [UserManagementController::class, 'changeRole'])->name('users.change-role');

    // KYC management
    Route::get('/kyc', [\App\Http\Controllers\Admin\KycController::class, 'index'])->name('kyc.index');
    Route::get('/kyc/{kyc}', [\App\Http\Controllers\Admin\KycController::class, 'show'])->name('kyc.show');
    Route::post('/kyc/{kyc}', [\App\Http\Controllers\Admin\KycController::class, 'update'])->name('kyc.update');

    // Product moderation
    Route::get('/moderation', [\App\Http\Controllers\Admin\ProductModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderation/{product}', [\App\Http\Controllers\Admin\ProductModerationController::class, 'show'])->name('moderation.show');
    Route::post('/moderation/{product}', [\App\Http\Controllers\Admin\ProductModerationController::class, 'update'])->name('moderation.update');

    // Analytics / Reporting
    Route::get('/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/farmers', [\App\Http\Controllers\Admin\AnalyticsController::class, 'farmers'])->name('analytics.farmers');
    Route::get('/analytics/buyers', [\App\Http\Controllers\Admin\AnalyticsController::class, 'buyers'])->name('analytics.buyers');
});
