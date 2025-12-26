<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Ustadz\DashboardController;
use App\Http\Controllers\Api\Ustadz\AttendanceController;
use App\Http\Controllers\Api\Ustadz\MemorizationController;
use App\Http\Controllers\Api\Ustadz\TargetController;
use App\Http\Controllers\Api\Ustadz\HalaqahReportController;

// Public Routes
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Ustadz Routes
    Route::prefix('ustadz')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Attendance
        Route::get('/attendances', [AttendanceController::class, 'index']);
        Route::post('/attendances', [AttendanceController::class, 'store']);
        Route::post('/attendances/bulk', [AttendanceController::class, 'bulkStore']);

        // Memorization (Setoran)
        Route::get('/memorizations/create', [MemorizationController::class, 'create']);
        Route::post('/memorizations', [MemorizationController::class, 'store']);
        Route::get('/memorizations/student/{student_id}', [MemorizationController::class, 'history']);

        // Targets & Rewards
        Route::get('/targets', [TargetController::class, 'index']);
        Route::post('/targets', [TargetController::class, 'store']);
        Route::post('/targets/{target}/grant-reward', [TargetController::class, 'grantReward']);

        // Halaqah Reports (Monthly)
        Route::get('/halaqah-reports', [HalaqahReportController::class, 'index']);
        Route::post('/halaqah-reports/submit', [HalaqahReportController::class, 'submit']);
    });
});
