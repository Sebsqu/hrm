<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/forget-password', [AuthController::class, 'forgetPassword'])->middleware('throttle:3,1');
    Route::get('/forget-password/{token}', [AuthController::class, 'showForgetPasswordForm'])->name('forget.password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:3,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/work', [DashboardController::class, 'work']);
    Route::post('/add-task', [DashboardController::class,'addTask']);
    Route::delete('/delete-task/{id}', [DashboardController::class, 'deleteTask']);
});
