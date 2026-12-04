<?php

declare(strict_types=1);

use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\KegiatanController;
use App\Http\Controllers\Public\PadukuhanPageController;
use App\Http\Controllers\Public\SurveyDiscoveryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

// Public Padukuhan information pages
Route::get('/profil', [PadukuhanPageController::class, 'profil'])->name('padukuhan.profil');
Route::get('/struktur', [PadukuhanPageController::class, 'struktur'])->name('padukuhan.struktur');
Route::get('/warga', [PadukuhanPageController::class, 'warga'])->name('padukuhan.warga');
Route::get('/kontak', [PadukuhanPageController::class, 'kontak'])->name('padukuhan.kontak');

// Public Warta (Articles)
Route::get('/article', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/search', [ArticleController::class, 'search'])->name('article.search');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('article.show');

// Public Kegiatan (register create before wildcard slug via resident routes, or put write routes cleanly)
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::middleware('auth')->group(function (): void {
    Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/kegiatan/{kegiatan}/edit', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('/kegiatan/{kegiatan}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{kegiatan}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
});
Route::get('/kegiatan/{slug}', [KegiatanController::class, 'show'])->name('kegiatan.show');

// Public Survey discovery & aggregate results
Route::get('/survey', [SurveyDiscoveryController::class, 'index'])->name('surveys.index');
Route::get('/survey/{slug}', [SurveyDiscoveryController::class, 'show'])->name('surveys.show');
Route::get('/survey/{slug}/results', [SurveyDiscoveryController::class, 'results'])->name('surveys.results');
