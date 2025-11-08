<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\BerandaController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');


Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
Route::get('/', function () {
    return view('pasien.beranda');
})->name('beranda');


Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');

Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');


use App\Http\Controllers\ReservasiController;

use App\Http\Controllers\JadwalReservasiController;

Route::middleware(['auth'])->group(function () {
    Route::get('/reservasi', [JadwalReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/create', [JadwalReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [JadwalReservasiController::class, 'store'])->name('reservasi.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
    Route::post('/bantuan', [BantuanController::class, 'store'])->name('bantuan.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
    Route::get('/layanan/create', [LayananController::class, 'create'])->name('layanan.create');
    Route::post('/layanan/store', [LayananController::class, 'store'])->name('layanan.store');
});

Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
Route::get('/konsultasi/create', [KonsultasiController::class, 'create'])->name('konsultasi.create');
Route::post('/konsultasi', [KonsultasiController::class, 'store'])->name('konsultasi.store');
Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');


/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Konsultasi Bidan Online
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('frontend'); // halaman landing
});

// Middleware auth kalau sudah login
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // ======================
    // 🏠 DASHBOARD PASIEN
    // ======================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

   
    // ======================
    // 📅 JADWAL & RESERVASI
    // ======================
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/reservasi', [JadwalController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal/store', [JadwalController::class, 'store'])->name('jadwal.store');

    // ======================
    // 🎓 EDUKASI IBU & ANAK
    // ======================
    Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');
    Route::get('/edukasi/{id}', [EdukasiController::class, 'show'])->name('edukasi.show');

    // ======================
    // 💌 CHAT DENGAN BIDAN
    // ======================
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');

    // ======================
    // 👩‍🍼 PROFIL SAYA
    // ======================
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil/update', [ProfilController::class, 'update'])->name('profil.update');

    // ======================
    // 🧾 RIWAYAT PEMERIKSAAN
    // ======================
    Route::get('/pemeriksaan', [PemeriksaanController::class, 'index'])->name('pemeriksaan.index');
    Route::get('/pemeriksaan/{id}', [PemeriksaanController::class, 'show'])->name('pemeriksaan.show');

    // ======================
    // 💳 PEMBAYARAN & PAKET
    // ======================
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/paket', [PembayaranController::class, 'paket'])->name('pembayaran.paket');
    Route::post('/pembayaran/proses', [PembayaranController::class, 'proses'])->name('pembayaran.proses');

    // ======================
    // ❓ BANTUAN & PANDUAN
    // ======================
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
});
