<?php

use Illuminate\Support\Facades\Route;

// Public & Informasi Umum
Route::view('/', 'public.home')->name('home');
Route::view('/edukasi', 'public.edukasi')->name('edukasi');
Route::view('/ruang-tunggu', 'public.ruang-tunggu')->name('ruang-tunggu');

// Autentikasi
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Profil Bersama (Semua Peran)
Route::view('/profil', 'shared.profil')->name('profil');

// Portal Pasien
Route::prefix('pasien')->name('pasien.')->group(function () {
    Route::view('/dashboard', 'pasien.dashboard')->name('dashboard');
    Route::view('/daftar-antrean', 'pasien.daftar-antrean')->name('daftar-antrean');
    Route::view('/riwayat', 'pasien.riwayat')->name('riwayat');
});

// Portal Dokter
Route::prefix('dokter')->name('dokter.')->group(function () {
    Route::view('/dashboard', 'dokter.dashboard')->name('dashboard');
    Route::view('/pemeriksaan', 'dokter.pemeriksaan')->name('pemeriksaan');
});

// Portal Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/antrean', 'admin.antrean')->name('antrean');
    Route::view('/kelola-data', 'admin.kelola-data')->name('kelola-data');
    Route::view('/inventory', 'admin.inventory')->name('inventory');
    Route::view('/edukasi', 'admin.edukasi')->name('edukasi');
});
