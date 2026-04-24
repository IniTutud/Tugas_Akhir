<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\LogController;

Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');

Route::post('/check-rfid', [AttendanceController::class, 'checkRfid'])
    ->name('attendance.check-rfid');

Route::post('/capture-attendance', [AttendanceController::class, 'captureAttendance'])
    ->name('attendance.capture-attendance');

Route::get('/attendance-success/{id}', [AttendanceController::class, 'success'])
    ->name('attendance.success');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('students', StudentController::class);

    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
});