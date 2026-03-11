<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('frontend.index');
})->name('frontend.home.index');

Route::get('/home', function () {
    return view('frontend.index');
})->name('frontend.home');
