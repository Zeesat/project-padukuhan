<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MencobaController;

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

Route::get('/prx', [MencobaController::class, 'prxesport']);

Route::get('/fnatic', [MencobaController::class, 'fnaticesport']);

Route::get('/fpx', [MencobaController::class, 'fpxesport']);

Route::get('/', [MencobaController::class, 'beranda']);