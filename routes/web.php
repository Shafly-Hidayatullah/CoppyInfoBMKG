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

Route::get('/iklim', function () {
    return view('iklim');
})->name('iklim');

Route::get('/login', function () {
    return view('login');
})->name('login');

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
Route::get('/gempa-bumi', function () {
    return view('gempa-detail');
})->name('gempa-detail');  

Route::get('/gempa-history', function () {
    return view('gempa-history');
})->name('gempa-history');
