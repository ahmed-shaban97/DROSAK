<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Assistant\ActivityLogController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');


    //notifications

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/mark-read/{notification}', [NotificationController::class, 'markAsRead'])->name('notifications.markRead');
});
Route::get('login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');
Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

Route::middleware(['auth', 'role:admin,teacher,assistant'])->group(function () {
    //Activity Logs
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});



require __DIR__ . '/student.php';
require __DIR__ . '/assistant.php';
require __DIR__ . '/teacher.php';
require __DIR__ . '/parent.php';