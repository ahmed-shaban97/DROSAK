<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\GroupController;
use App\Http\Controllers\Student\ContentController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\SubscriptionController;
use App\Http\Controllers\Student\AssignmentSubmissionController;

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'role:student,parent'])
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/subscriptions', [SubscriptionController::class, 'index'])
        ->name('subscriptions.index');
        });

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'role:student'])
    ->group(function () {
        Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
        Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
        Route::get('groups/{group}/contents/{content}',[ContentController::class, 'show'])->name('groups.contents.show');
        Route::post('groups/{group}/contents/{content}/submission',[AssignmentSubmissionController::class, 'store'])->name('assignment.submission.store');

        });