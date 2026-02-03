<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\FollowerController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/master', [DashboardController::class, 'masterDashboard'])->name('dashboard.master');
    Route::get('/dashboard/follower', [DashboardController::class, 'followerDashboard'])->name('dashboard.follower');

    // Master Routes
    Route::prefix('master')->group(function () {
        Route::get('/trades', [MasterController::class, 'showTrades'])->name('master.trades');
        Route::post('/trades', [MasterController::class, 'executeTrade'])->name('master.executeTrade');
        Route::get('/risk-settings', [MasterController::class, 'showRiskSettings'])->name('master.riskSettings');
        Route::post('/risk-settings', [MasterController::class, 'updateRiskSettings'])->name('master.updateRiskSettings');
    });

    // Follower Routes
    Route::prefix('follower')->group(function () {
        Route::get('/trades', [FollowerController::class, 'viewTrades'])->name('follower.trades');
        Route::post('/trades/log', [FollowerController::class, 'logTrade'])->name('follower.logTrade');
    });
});