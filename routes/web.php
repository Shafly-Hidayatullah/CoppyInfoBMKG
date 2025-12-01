<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClimateController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\SatelliteImageryController;

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/lainnya', function () {
    return view('lainnya');
})->name('lainnya');

Route::get('/gempa-bumi', function () {
    return view('gempa');
})->name('gempa');

Route::get('/iklim', function () {
    return view('iklim');
})->name('iklim');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/cuaca', function () {
    return view('cuaca');
})->name('cuaca');


// --- 5026231175 CLIMATE ROUTES ---
// Taruh route custom (filter) SEBELUM resource agar tidak dianggap sebagai {id}
Route::get('climate/filter', [ClimateController::class, 'filterByDate'])->name('climate.filter');
Route::resource('climate', ClimateController::class);

// --- 5026231175 WEATHER ROUTES ---
Route::get('weather/location/{locationId}', [WeatherController::class, 'getByLocation'])->name('weathers.location');
Route::resource('weather', WeatherController::class);

// --- 5026231175 SATELLITE ROUTES ---
Route::get('satellite/filter', [SatelliteImageryController::class, 'filterByInterval'])->name('satellite.filter');
Route::resource('satellite', SatelliteImageryController::class);
