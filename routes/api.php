<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import semua controller API (di bawah namespace V1)
use App\Http\Controllers\Api\V1\LocationController;
use App\Http\Controllers\Api\V1\TimestampController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\EarthquakeController;
use App\Http\Controllers\Api\V1\AirQualityController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Gunakan prefix 'v1' untuk versioning API
Route::prefix('v1')->group(function () {

    // Daftarkan semua endpoint CRUD API
    Route::apiResource('locations', LocationController::class);
    Route::apiResource('timestamps', TimestampController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('earthquakes', EarthquakeController::class);
    
    // API Route untuk Air Quality
    Route::apiResource('air-quality', AirQualityController::class);
});