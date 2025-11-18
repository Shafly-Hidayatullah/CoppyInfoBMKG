<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. Import semua controller Anda
use App\Http\Controllers\Api\V1\LocationController;
use App\Http\Controllers\Api\V1\TimestampController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\EarthquakeController;
use App\Http\Controllers\Api\V1\AirQualityController;

// 2. Gunakan prefix 'v1' untuk versioning
Route::prefix('v1')->group(function () {

    // 3. Daftarkan semua endpoint CRUD secara otomatis
    Route::apiResource('locations', LocationController::class);
    Route::apiResource('timestamps', TimestampController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('earthquakes', EarthquakeController::class);
    
    // Ganti nama 'air-quality' agar URL-nya konsisten (pakai dash)
    Route::apiResource('air-quality', AirQualityController::class);

});