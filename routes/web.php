<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;

// Public & Informasi Umum
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/edukasi', [PublicController::class, 'edukasi'])->name('edukasi');
Route::get('/edukasi/{slug}', [PublicController::class, 'edukasiDetail'])->name('edukasi.show');
Route::get('/ruang-tunggu', [PublicController::class, 'ruangTunggu'])->name('ruang-tunggu');
Route::get('/ruang-tunggu/status', [PublicController::class, 'ruangTungguStatus'])->name('ruang-tunggu.status');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Logout & Profil Bersama (Semua Peran yang Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profil.photo');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});

// Portal Pasien
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
    Route::view('/dashboard', 'pasien.dashboard')->name('dashboard');
    Route::view('/daftar-antrean', 'pasien.daftar-antrean')->name('daftar-antrean');
    Route::view('/riwayat', 'pasien.riwayat')->name('riwayat');
});

// Portal Dokter
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {
    Route::view('/dashboard', 'dokter.dashboard')->name('dashboard');
    Route::view('/pemeriksaan', 'dokter.pemeriksaan')->name('pemeriksaan');
});

// Portal Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/antrean', 'admin.antrean')->name('antrean');
    Route::view('/kelola-data', 'admin.kelola-data')->name('kelola-data');
    Route::view('/inventory', 'admin.inventory')->name('inventory');
    Route::view('/edukasi', 'admin.edukasi')->name('edukasi');
});