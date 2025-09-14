<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClassesController;
use App\Http\Controllers\Api\ModulController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\LogoutController;
use App\Http\Controllers\Api\UserController;


// < ============================================================================ Auth ============================================================================ >
// route public (tanpa login)
Route::post('/register', App\Http\Controllers\Api\RegisterController::class)->name('register');
Route::post('/login', App\Http\Controllers\Api\LoginController::class)->name('login');

// route yang butuh login
Route::middleware('auth:api')->get('/profile', function (Request $request) {
    return $request->user();
});
Route::middleware('auth:api')->group(function () {
    Route::delete('/logout', [LogoutController::class, '__invoke']);
});
// < ============================================================================ Auth ============================================================================ >


// < ============================================================================ Classess ============================================================================ >
// route public (tanpa login)
Route::get('/classes', [ClassesController::class, 'index']);
Route::get('/classes/{class}', [ClassesController::class, 'show']);

// route yang butuh login
Route::middleware('auth:api')->group(function () {
    Route::post('/classes', [ClassesController::class, 'store']);
    Route::put('/classes/{class}', [ClassesController::class, 'update']);
    Route::delete('/classes/{class}', [ClassesController::class, 'destroy']);
});
// < ============================================================================ Classess ============================================================================ >


// < ============================================================================ Moduls ============================================================================ >
// route public (tanpa login)
Route::get('/moduls', [ModulController::class, 'index']);
Route::get('/moduls/{modul}', [ModulController::class, 'show']);

// route yang butuh login
Route::middleware('auth:api')->group(function () {
    Route::post('/moduls', [ModulController::class, 'store']);
    Route::put('/moduls/{modul}', [ModulController::class, 'update']);
    Route::delete('/moduls/{modul}', [ModulController::class, 'destroy']);
});
// < ============================================================================ Moduls ============================================================================ >

// < ============================================================================ Reports ============================================================================ >
// route public (tanpa login)
Route::get('/reports', [ReportController::class, 'index']);
Route::get('/reports/{report}', [ReportController::class, 'show']);

// route yang butuh login
Route::middleware('auth:api')->group(function () {
    Route::post('/reports', [ReportController::class, 'store']);
    Route::put('/reports/{report}', [ReportController::class, 'update']);
    Route::delete('/reports/{report}', [ReportController::class, 'destroy']);
});
// < ============================================================================ Reports ============================================================================ >

// < ============================================================================ Schedules ============================================================================ >
// route public (tanpa login)
Route::get('/schedules', [ScheduleController::class, 'index']);
Route::get('/schedules/{schedule}', [ScheduleController::class, 'show']);

// route yang butuh login
Route::middleware('auth:api')->group(function () {
    Route::post('/schedules', [ScheduleController::class, 'store']);
    Route::put('/schedules/{schedule}', [ScheduleController::class, 'update']);
    Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy']);
});
// < ============================================================================ Schedules ============================================================================ >

// < ============================================================================ users ============================================================================ >
// route public (tanpa login)
Route::get('/users', [UserController::class, 'index']);
// < ============================================================================ users ============================================================================ >
