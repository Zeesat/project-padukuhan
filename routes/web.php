<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MencobaController;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', [
        'name' => 'Ale',
        'email' => 'ale@gmail.com'
    ]);
});

Route::get('/profil', [MencobaController::class, 'profil']);

Route::get('/kegiatan', [MencobaController::class, 'kegiatan']);

Route::get('/struktur', [MencobaController::class, 'struktur']);

Route::get('/warga', [MencobaController::class, 'warga']);

Route::get('/', [MencobaController::class, 'beranda']);

Route::get('/article', [ArticleController::class, 'index']);

Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');

Route::post('/article', [ArticleController::class, 'store'])->name('article.store');