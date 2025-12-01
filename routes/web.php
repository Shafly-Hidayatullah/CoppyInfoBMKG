<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AirQualityDashboardController;
use App\Http\Controllers\EarthquakeDashboardController;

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

Route::get('/cuaca', function () {
    return view('cuaca');
})->name('cuaca');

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