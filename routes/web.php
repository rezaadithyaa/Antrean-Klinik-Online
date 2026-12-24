<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public & Informasi Umum
Route::view('/', 'public.home')->name('home');
Route::view('/edukasi', 'public.edukasi')->name('edukasi');
Route::view('/ruang-tunggu', 'public.ruang-tunggu')->name('ruang-tunggu');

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
    Route::view('/profil', 'shared.profil')->name('profil');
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