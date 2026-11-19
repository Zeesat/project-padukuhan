<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\MencobaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/about', function () {
    return view('about', [
        'name' => 'Ale',
        'email' => 'ale@gmail.com',
    ]);
});

Route::get('/profil', [MencobaController::class, 'profil']);

Route::resource('kegiatan', KegiatanController::class)->middleware('auth');

Route::get('/struktur', [MencobaController::class, 'struktur']);

Route::get('/warga', [MencobaController::class, 'warga']);

Route::view('/home', 'home')->middleware('auth')->name('home');

Route::get('/article', [ArticleController::class, 'index'])->name('article.index');

Route::get('/article/search', [ArticleController::class, 'search'])->name('article.search');

Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('article.show');

Route::middleware('auth')->group(function (): void {
    Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');

    Route::get('/article/{article}/edit', [ArticleController::class, 'edit'])->name('article.edit');

    Route::put('/article/{article}', [ArticleController::class, 'update'])->name('article.update');

    Route::post('/article', [ArticleController::class, 'store'])->name('article.store');

    Route::delete('/article/{article}', [ArticleController::class, 'destroy'])->name('article.destroy');
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::resource('users', UserController::class);
});
