<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/properti', function () {
    return view('properti');
});

Route::get('/layanan', function () {
    return view('layanan');
});