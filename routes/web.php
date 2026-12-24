<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\MedicineController as AdminMedicineController;
use App\Http\Controllers\Admin\PolyclinicController as AdminPolyclinicController;
use App\Http\Controllers\Admin\PrescriptionController as AdminPrescriptionController;
use App\Http\Controllers\Admin\QueueController as AdminQueueController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\DashboardController as DokterDashboardController;
use App\Http\Controllers\Dokter\ExaminationController as DokterExaminationController;
use App\Http\Controllers\Dokter\VerificationController as DokterVerificationController;
use App\Http\Controllers\Pasien\DashboardController as PasienDashboardController;
use App\Http\Controllers\Pasien\HistoryController as PasienHistoryController;
use App\Http\Controllers\Pasien\QueueController as PasienQueueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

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
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Antrean & Pendaftaran Loket
    Route::get('/antrean', [AdminQueueController::class, 'index'])->name('antrean');
    Route::post('/antrean/loket', [AdminQueueController::class, 'storeWalkIn'])->name('antrean.loket');
    Route::patch('/antrean/{queue}/status', [AdminQueueController::class, 'updateStatus'])->name('antrean.status');

    // Master Data (Poliklinik, Dokter, Jadwal)
    Route::get('/kelola-data', [AdminPolyclinicController::class, 'index'])->name('kelola-data');
    Route::post('/poliklinik', [AdminPolyclinicController::class, 'store'])->name('poliklinik.store');
    Route::put('/poliklinik/{polyclinic}', [AdminPolyclinicController::class, 'update'])->name('poliklinik.update');
    Route::delete('/poliklinik/{polyclinic}', [AdminPolyclinicController::class, 'destroy'])->name('poliklinik.destroy');

    Route::post('/dokter', [AdminDoctorController::class, 'store'])->name('dokter.store');
    Route::put('/dokter/{doctor}', [AdminDoctorController::class, 'update'])->name('dokter.update');
    Route::patch('/dokter/{doctor}/toggle-active', [AdminDoctorController::class, 'toggleActive'])->name('dokter.toggle');

    Route::post('/jadwal', [AdminScheduleController::class, 'store'])->name('jadwal.store');
    Route::put('/jadwal/{schedule}', [AdminScheduleController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{schedule}', [AdminScheduleController::class, 'destroy'])->name('jadwal.destroy');

    // Farmasi & Inventori Obat
    Route::get('/inventory', [AdminMedicineController::class, 'index'])->name('inventory');
    Route::post('/obat', [AdminMedicineController::class, 'store'])->name('obat.store');
    Route::put('/obat/{medicine}', [AdminMedicineController::class, 'update'])->name('obat.update');
    Route::post('/obat/{medicine}/stok', [AdminMedicineController::class, 'adjustStock'])->name('obat.stok');
    Route::delete('/obat/{medicine}', [AdminMedicineController::class, 'destroy'])->name('obat.destroy');
    Route::post('/resep/{prescription}/serahkan', [AdminPrescriptionController::class, 'dispense'])->name('resep.serahkan');

    // Edukasi CMS
    Route::get('/edukasi', [AdminArticleController::class, 'index'])->name('edukasi');
    Route::post('/edukasi', [AdminArticleController::class, 'store'])->name('edukasi.store');
    Route::put('/edukasi/{article}', [AdminArticleController::class, 'update'])->name('edukasi.update');
    Route::delete('/edukasi/{article}', [AdminArticleController::class, 'destroy'])->name('edukasi.destroy');
});
