<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/api/enrollments-count', [DashboardController::class, 'getEnrollmentsCount']);
Route::get('/api/chart-data', [DashboardController::class, 'getChartData']);

// Resource Routes
Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
Route::resource('registrations', RegistrationController::class)->except(['show', 'edit', 'update']);