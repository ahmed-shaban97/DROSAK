<?php

use App\Http\Controllers\Assistant\ActivityLogController;
use App\Http\Controllers\Assistant\AttendanceController;
use App\Http\Controllers\Assistant\ContentController;
use App\Http\Controllers\Assistant\DashboardController;
use App\Http\Controllers\Assistant\GradeController;
use App\Http\Controllers\Assistant\GroupController;
use App\Http\Controllers\Assistant\GroupStudentController;
use App\Http\Controllers\Assistant\PaymentController;
use App\Http\Controllers\Assistant\RefundController;
use App\Http\Controllers\Assistant\ScheduleController;
use App\Http\Controllers\Assistant\StudentAttendanceController;
use App\Http\Controllers\Assistant\StudentController;
use App\Http\Controllers\Assistant\StudentReportsController;
use App\Http\Controllers\Assistant\SubscriptionController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;

Route::prefix("assistant")->name("assistant.")->middleware(['auth','role:assistant,teacher'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Groups & Schedules
    Route::resource('groups', GroupController::class);
    Route::resource('groups.schedules', ScheduleController::class);
    Route::get('groups/schedules/all', [ScheduleController::class, 'allSchedules'])->name('groups.schedules.all');
    Route::get('groups/schedules/today', [ScheduleController::class, 'todaysSchedules'])->name('groups.schedules.today');

    // Group Students
    Route::get('groups/{group}/students/create', [GroupStudentController::class, 'create'])->name('groups.students.create');
    Route::post('groups/{group}/students', [GroupStudentController::class, 'store'])->name('groups.students.store');

    // Students
    Route::get('students/attach', [StudentController::class, 'attachForm'])
    ->name('students.attach');

Route::post('students/attach', [StudentController::class, 'attachStore'])
    ->name('students.attach.store');

// Attach existing parent to student
Route::get('students/attach-parent', [StudentController::class, 'attachParentForm'])
    ->name('students.attach-parent');

Route::post('students/attach-parent', [StudentController::class, 'attachParentStore'])
    ->name('students.attach-parent.store');

    Route::resource('students', StudentController::class);

    // Group Attendance
    Route::prefix('groups/{group}')->name('groups.attendance.')->group(function () {
        Route::get('create', [AttendanceController::class, 'create'])->name('create');
        Route::post('store', [AttendanceController::class, 'store'])->name('store');
        Route::get('{attendance}/edit', [AttendanceController::class, 'edit'])->name('edit');
        Route::put('{attendance}', [AttendanceController::class, 'update'])->name('update');
    });

    // Student Reports
    Route::get('students/{student}/attendance', [StudentReportsController::class, 'attendance'])->name('students.attendance');
    Route::get('students/{student}/grades', [StudentReportsController::class, 'grades'])->name('students.grades');

    // Contents
    Route::resource('groups.contents', ContentController::class);
    Route::get('groups-contents', [ContentController::class, 'groupsIndex'])->name('groups.contents.groups_index');

    // Grades
    Route::get('groups/{group}/contents/{content}/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::post('groups/{group}/contents/{content}/grades', [GradeController::class, 'store'])->name('grades.store');

    //Subscriptions
    Route::resource('subscriptions', SubscriptionController::class);

    //Payments
    Route::prefix('payments')->name('payments.')->group(function () {
    Route::get('/', [PaymentController::class, 'index'])->name('index');
    Route::get('create/{subscription?}', [PaymentController::class, 'create'])->name('create');
    Route::post('/', [PaymentController::class, 'store'])->name('store');
    Route::get('{payment}', [PaymentController::class, 'show'])->name('show');
    Route::get('{payment}/refund', [RefundController::class, 'create'])->name('refund.create');
Route::post('{payment}/refund', [RefundController::class, 'store'])->name('refund.store');
});
    // Parents for Assistant
Route::get('parents/create', [StudentController::class, 'createParent'])->name('parents.create');
Route::post('parents', [StudentController::class, 'storeParent'])->name('parents.store');
Route::delete('parents/{parent}', [StudentController::class, 'destroyParent'])->name('parents.destroy');



    });
