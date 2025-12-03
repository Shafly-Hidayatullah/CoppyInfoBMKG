<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClimateController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\SatelliteImageryController;
use App\Http\Controllers\AirQualityDashboardController;
use App\Http\Controllers\EarthquakeDashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\GempaController;
use App\Http\Controllers\VolcanoController;

Route::get('/login', [LoginController::class, 'loginform'])->name('login');
Route::post('/login', [LoginController::class, 'selectLocation'])->name('login.select');

Route::get('/gempa-bumi/{id?}', [GempaController::class, 'getGempaDetail'])->name('gempa-detail');
Route::get('/gempa-history', [GempaController::class, 'getGempaHistory'])->name('gempa-history');
Route::get('/', [GempaController::class, 'getGempaHome'])->name('home');

Route::get('/lainnya', function () {
    return view('lainnya');
})->name('lainnya');

Route::get('/iklim', function () {
    return view('iklim');
})->name('iklim');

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
Route::get('/udara', function () {
    return view('udara');
})->name('udara');

Route::get('/gunung', function () {
    return view('gunung');
})->name('gunung');

Route::get('/satelit', function () {
    return view('satelit');
})->name('satelit');


// BLOCK ROUTE CRUD DASHBOARD KUALITAS UDARA (HARUS DI WEB.PHP)
Route::controller(AirQualityDashboardController::class)->group(function () {
    // READ (Tampilkan Dashboard)
    // URI: /dashboard/air-quality
    Route::get('/dashboard/air-quality', 'index')->name('air-quality.dashboard'); 

    // CREATE (Tambah Data)
    Route::post('/dashboard/air-quality', 'store')->name('air-quality.store');

    // UPDATE (Perbarui Data)
    Route::put('/dashboard/air-quality/{id}', 'update')->name('air-quality.update');

    // DELETE (Hapus Data)
    Route::delete('/dashboard/air-quality/{id}', 'destroy')->name('air-quality.destroy');
});

Route::controller(EarthquakeDashboardController::class)->group(function () {
    // READ (Tampilkan Dashboard)
    // URI: /dashboard/earthquakes
    Route::get('/dashboard/earthquakes', 'index')->name('earthquake.dashboard'); 

    // CREATE (Tambah Data)
    Route::post('/dashboard/earthquakes', 'store')->name('earthquake.store');

    // UPDATE (Perbarui Data)
    // URI: /dashboard/earthquakes/{id} dengan method PUT/PATCH
    Route::put('/dashboard/earthquakes/{id}', 'update')->name('earthquake.update');

    // DELETE (Hapus Data)
    // URI: /dashboard/earthquakes/{id} dengan method DELETE
    Route::delete('/dashboard/earthquakes/{id}', 'destroy')->name('earthquake.destroy');
});

Route::get('/volcanoes', [VolcanoController::class, 'index']);
