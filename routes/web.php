<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Pasien\DashboardController as PasienDashboardController;
use App\Http\Controllers\Pasien\HistoryController as PasienHistoryController;
use App\Http\Controllers\Pasien\QueueController as PasienQueueController;
use App\Http\Controllers\Dokter\DashboardController as DokterDashboardController;
use App\Http\Controllers\Dokter\ExaminationController as DokterExaminationController;
use App\Http\Controllers\Dokter\VerificationController as DokterVerificationController;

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
    Route::get('/dashboard', [PasienDashboardController::class, 'index'])->name('dashboard');
    Route::get('/daftar-antrean', [PasienQueueController::class, 'create'])->name('daftar-antrean');
    Route::post('/daftar-antrean', [PasienQueueController::class, 'store'])->name('daftar-antrean.store');
    Route::get('/antrean/{token}', [PasienQueueController::class, 'show'])->name('antrean.show');
    Route::put('/antrean/{queue}/keluhan', [PasienQueueController::class, 'updateComplaint'])->name('antrean.keluhan');
    Route::post('/antrean/{queue}/batal', [PasienQueueController::class, 'cancel'])->name('antrean.batal');
    Route::get('/riwayat', [PasienHistoryController::class, 'index'])->name('riwayat');
});

// Portal Dokter
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/dashboard', [DokterDashboardController::class, 'index'])->name('dashboard');
    Route::post('/antrean/{queue}/verifikasi', [DokterVerificationController::class, 'verify'])->name('antrean.verifikasi');
    Route::post('/antrean/{queue}/panggil', [DokterVerificationController::class, 'call'])->name('antrean.panggil');
    Route::post('/antrean/{queue}/lewati', [DokterVerificationController::class, 'skip'])->name('antrean.lewati');
    Route::post('/antrean/{queue}/selesai', [DokterVerificationController::class, 'finish'])->name('antrean.selesai');
    Route::get('/pemeriksaan', [DokterExaminationController::class, 'index'])->name('pemeriksaan');
    Route::get('/pemeriksaan/{queue}', [DokterExaminationController::class, 'show'])->name('pemeriksaan.show');
    Route::post('/pemeriksaan/{queue}', [DokterExaminationController::class, 'store'])->name('pemeriksaan.store');
});

// Portal Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/antrean', 'admin.antrean')->name('antrean');
    Route::view('/kelola-data', 'admin.kelola-data')->name('kelola-data');
    Route::view('/inventory', 'admin.inventory')->name('inventory');
    Route::view('/edukasi', 'admin.edukasi')->name('edukasi');
});