<?php

declare(strict_types=1);

use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Resident\DashboardController;
use App\Http\Controllers\Resident\NotificationController;
use App\Http\Controllers\Resident\ProfileSecurityController;
use App\Http\Controllers\Resident\ReportAttachmentController;
use App\Http\Controllers\Resident\ReportController;
use App\Http\Controllers\Resident\SurveyParticipationController;
use Illuminate\Support\Facades\Route;

// Laporan guidance & resident tracking landing
Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

Route::middleware('auth')->group(function (): void {
    // Resident Dashboard & Own Content
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/konten-saya', [DashboardController::class, 'content'])->name('resident.content');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca');

    // Profile & Security
    Route::get('/profil-akun', [ProfileSecurityController::class, 'edit'])->name('profile.edit');
    Route::put('/profil-akun', [ProfileSecurityController::class, 'update'])->name('profile.update');
    Route::put('/profil-akun/password', [ProfileSecurityController::class, 'updatePassword'])->name('profile.password.update');

    // Notification Center & Email Preferences
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::put('/notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences.update');

    // Resident Warta write routes (gated by ArticlePolicy)
    Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
    Route::post('/article', [ArticleController::class, 'store'])->name('article.store');
    Route::get('/article/{article}/edit', [ArticleController::class, 'edit'])->name('article.edit');
    Route::put('/article/{article}', [ArticleController::class, 'update'])->name('article.update');
    Route::delete('/article/{article}', [ArticleController::class, 'destroy'])->name('article.destroy');
});

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::post('/survey/{slug}/response', [SurveyParticipationController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('surveys.respond');

    Route::get('/laporan/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [ReportController::class, 'store'])
        ->middleware('throttle:15,1')
        ->name('reports.store');
    Route::post('/laporan/{report}/follow-up', [ReportController::class, 'followUp'])
        ->middleware('throttle:20,1')
        ->name('reports.followUp');
    Route::post('/laporan/{report}/withdraw', [ReportController::class, 'withdraw'])->name('reports.withdraw');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/laporan/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/laporan/{report}/attachments/{attachment}', [ReportAttachmentController::class, 'download'])
        ->name('reports.attachments.download');
});
