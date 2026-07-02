<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;

// -----------------------------------------------------------------------
// PUBLIC — halaman awal redirect ke login
// -----------------------------------------------------------------------
Route::get('/', fn() => redirect()->route('login'));

// -----------------------------------------------------------------------
// AUTH — login, register, logout
// -----------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// -----------------------------------------------------------------------
// MASYARAKAT — hanya role masyarakat
// -----------------------------------------------------------------------
Route::middleware(['auth', 'role:masyarakat'])->prefix('masyarakat')->name('masyarakat.')->group(function () {
    Route::get('/dashboard',            [PengaduanController::class, 'index'])->name('dashboard');
    Route::get('/pengaduan/buat',       [PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan',           [PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}/ubah', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
    Route::put('/pengaduan/{pengaduan}',      [PengaduanController::class, 'update'])->name('pengaduan.update');
    Route::delete('/pengaduan/{pengaduan}',   [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
});

// -----------------------------------------------------------------------
// PETUGAS — hanya role petugas
// -----------------------------------------------------------------------
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard',                            [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('/masyarakat',                           [PetugasController::class, 'akunMasyarakat'])->name('masyarakat');
    Route::post('/pengaduan/{pengaduan}/verifikasi',    [PetugasController::class, 'verifikasi'])->name('pengaduan.verifikasi');
    Route::post('/pengaduan/{pengaduan}/tanggapi',      [PetugasController::class, 'tanggapi'])->name('pengaduan.tanggapi');
    Route::delete('/pengaduan/{pengaduan}',             [PetugasController::class, 'destroy'])->name('pengaduan.destroy');
    Route::get('/pengaduan/{pengaduan}/print',          [PetugasController::class, 'print'])->name('pengaduan.print');
});
