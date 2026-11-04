<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RobotController;

// Landing Page Utama
Route::get('/', function () {
    return view('welcome');
});

// Halaman Simulasi & Panduan Praktik (Dapat Diakses Publik)
Route::get('/simulasi', function () {
    return view('simulasi');
})->name('simulasi');

// Dashboard Admin & CRUD IoT (Terproteksi Khusus Staff: Admin/Guru)
Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('/dashboard', [RobotController::class, 'index'])->name('dashboard');
    Route::post('/robots', [RobotController::class, 'store'])->name('robots.store');
    Route::put('/robots/{robot}', [RobotController::class, 'update'])->name('robots.update');
    Route::delete('/robots/{robot}', [RobotController::class, 'destroy'])->name('robots.destroy');
});

require __DIR__.'/auth.php';