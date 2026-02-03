<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\Api\MirrorController;

// Authentication routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Master routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/master/dashboard', [DashboardController::class, 'masterDashboard']);
    Route::post('/master/trade', [MasterController::class, 'executeTrade']);
    Route::post('/master/risk-settings', [MasterController::class, 'updateRiskSettings']);
});

// Follower routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/follower/dashboard', [DashboardController::class, 'followerDashboard']);
    Route::get('/follower/trades', [FollowerController::class, 'getTrades']);
});

// API routes for trade mirroring
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/mirror/trades', [MirrorController::class, 'getMirroredTrades']);
    Route::post('/mirror/settings', [MirrorController::class, 'updateMirrorSettings']);
});