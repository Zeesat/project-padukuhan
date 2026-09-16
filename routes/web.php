<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', [
        'name' => 'Ale',
        'email' => 'ale@gmail.com'
    ]);
});

Route::get('/boom', [MencobaController::class, 'boomesport']);