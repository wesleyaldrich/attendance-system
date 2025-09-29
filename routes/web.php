<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AttendanceController::class, 'index']);
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.submit');
