<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Teacher\AssistantController;
use App\Http\Controllers\Teacher\DashboardController;

Route::prefix('teacher')
    ->name('teacher.')
    ->middleware(['auth', 'role:teacher'])
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
                    Route::resource('assistants', AssistantController::class);

        });
