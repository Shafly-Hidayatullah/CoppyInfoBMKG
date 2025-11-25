<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\GempaController;

Route::get('/login', [LoginController::class, 'loginform'])->name('login');
Route::post('/login', [LoginController::class, 'selectLocation'])->name('login.select');

Route::get('/gempa-bumi/{id?}', [GempaController::class, 'getGempaDetail'])->name('gempa-detail');
Route::get('/gempa-history', [GempaController::class, 'getGempaHistory'])->name('gempa-history');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/lainnya', function () {
    return view('lainnya');
})->name('lainnya');

Route::get('/iklim', function () {
    return view('iklim');
})->name('iklim');

Route::get('/cuaca', function () {
    return view('cuaca');
})->name('cuaca');

Route::get('/udara', function () {
    return view('udara');
})->name('udara');

Route::get('/gunung', function () {
    return view('gunung');
})->name('gunung');

Route::get('/satelit', function () {
    return view('satelit');
})->name('satelit');

