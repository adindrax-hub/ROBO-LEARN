<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RobotController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\UserController;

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

// Dokumen: unduh untuk semua pengguna login; kelola (lihat/unggah/hapus) hanya Admin/Guru
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dokumen/{id}/download', [DokumenController::class, 'download'])->name('dokumen.download');

    Route::middleware('staff')->group(function () {
        Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
        Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
        Route::delete('/dokumen/{id}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
    });
});

// Materi praktikum: semua pengguna yang sudah login (siswa, guru, admin)
Route::get('/materi', [MateriController::class, 'index'])->middleware('auth')->name('materi.index');

// Kelola pengguna: khusus Admin (registrasi publik ditutup, akun dibuat Admin)
Route::middleware(['auth', 'admin'])->prefix('admin/pengguna')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::post('/import', [UserController::class, 'import'])->name('import');
    Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset');
    Route::patch('/{user}/role', [UserController::class, 'updateRole'])->name('role');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->group(function () {
    // Tambahkan 3 route profile bawaan Laravel ini:
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';