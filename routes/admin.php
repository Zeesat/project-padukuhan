<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEditorialController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\Admin\AdminPadukuhanController;
use App\Http\Controllers\Admin\AdminSurveyController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.overview');

    Route::resource('users', UserController::class);

    // Admin Editorial Moderation Lists
    Route::get('/admin/warta', [AdminEditorialController::class, 'articles'])->name('admin.warta.index');
    Route::get('/admin/kegiatan', [AdminEditorialController::class, 'kegiatan'])->name('admin.kegiatan.index');

    // Admin Padukuhan Settings & Broadcasts
    Route::get('/admin/padukuhan', [AdminPadukuhanController::class, 'edit'])->name('admin.padukuhan.edit');
    Route::put('/admin/padukuhan', [AdminPadukuhanController::class, 'update'])->name('admin.padukuhan.update');
    Route::post('/admin/broadcasts', [AdminPadukuhanController::class, 'broadcast'])
        ->middleware('throttle:5,1')
        ->name('admin.broadcasts.store');

    // Admin Survey Management
    Route::prefix('admin/surveys')->name('admin.surveys.')->group(function (): void {
        Route::get('/', [AdminSurveyController::class, 'index'])->name('index');
        Route::get('/create', [AdminSurveyController::class, 'create'])->name('create');
        Route::post('/', [AdminSurveyController::class, 'store'])->name('store');
        Route::get('/{survey}/edit', [AdminSurveyController::class, 'edit'])->name('edit');
        Route::put('/{survey}', [AdminSurveyController::class, 'update'])->name('update');
        Route::patch('/{survey}/status', [AdminSurveyController::class, 'updateStatus'])->name('status');
        Route::get('/{survey}/preview', [AdminSurveyController::class, 'preview'])->name('preview');
        Route::get('/{survey}/results', [AdminSurveyController::class, 'results'])->name('results');
        Route::get('/{survey}/export', [AdminSurveyController::class, 'export'])->name('export');
        Route::delete('/{survey}', [AdminSurveyController::class, 'destroy'])->name('destroy');
    });

    // Admin Laporan Triage Queue
    Route::prefix('admin/laporan')->name('admin.laporan.')->group(function (): void {
        Route::get('/', [AdminLaporanController::class, 'index'])->name('index');
        Route::get('/{report}', [AdminLaporanController::class, 'show'])->name('show');
        Route::patch('/{report}', [AdminLaporanController::class, 'update'])->name('update');
        Route::post('/{report}/internal-note', [AdminLaporanController::class, 'storeInternalNote'])->name('internalNote');
    });
});
