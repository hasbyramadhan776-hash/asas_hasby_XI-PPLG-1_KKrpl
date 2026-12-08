<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});
Route::get('/dg', function () {
    return view('dg');
});
Route::get('/about', function () {
    return view('about');
});