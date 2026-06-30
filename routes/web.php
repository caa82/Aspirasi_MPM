<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;

// Student Routes
Route::get('/', [AspirationController::class, 'index'])->name('home');
Route::post('/aspirasi', [AspirationController::class, 'store'])->name('aspirasi.store');
Route::get('/track', [AspirationController::class, 'track'])->name('aspirasi.track');
Route::get('/kinerja', [AspirationController::class, 'kinerja'])->name('aspirasi.kinerja');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes (MPM)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/aspirasi/{id}/status', [AdminController::class, 'updateStatus'])->name('status.update');
    Route::post('/aspirasi/{id}/tanggapan', [AdminController::class, 'addTanggapan'])->name('tanggapan.add');
    Route::get('/export/pdf', [AdminController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/export/excel', [AdminController::class, 'exportExcel'])->name('export.excel');
});
