<?php

use Illuminate\Support\Facades\Route;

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


// 5026231175 Route untuk Climate dan Weather
Route::get('/climates/filter', [ClimateController::class, 'filterByDate'])->name('climates.filter');
Route::get('/weathers/location/{locationId}', [WeatherController::class, 'getByLocation'])->name('weathers.location');

Route::resource('climates', ClimateController::class);
Route::resource('weathers', WeatherController::class);

// 5026231175 Route untuk Satellite Imagery
Route::resource('satellite', SatelliteImageryController::class);
Route::get('/satellite-filter', [SatelliteImageryController::class, 'filterByInterval'])->name('satellite.filter');
