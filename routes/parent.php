<?php

use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('parent')
    ->name('parent.')
    ->middleware(['auth', 'role:parent'])
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/subscriptions', [SubscriptionController::class, 'index'])
        ->name('subscriptions.index');
        });
