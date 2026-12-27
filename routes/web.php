<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Karyawan;
use App\Http\Controllers\Pemohon;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal-kunjungan', [HomeController::class, 'jadwalKunjungan'])->name('jadwal-kunjungan');
Route::get('/struktur-karyawan', [HomeController::class, 'strukturKaryawan'])->name('struktur-karyawan');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'register'])->name('daftar.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Pemohon
Route::middleware(['auth', 'role:pemohon'])->prefix('pemohon')->name('pemohon.')->group(function () {
    Route::get('/dashboard', [Pemohon\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kunjungan', [Pemohon\KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('/histori', [Pemohon\HistoriController::class, 'index'])->name('histori.index');
});

// Panel Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/karyawan', [Admin\KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/kunjungan', [Admin\KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('/setting-kunjungan', [Admin\SettingKunjunganController::class, 'index'])->name('setting-kunjungan.index');
    Route::get('/kegiatan', [Admin\KegiatanController::class, 'index'])->name('kegiatan.index');
});

// Panel Karyawan
Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [Karyawan\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kunjungan', [Karyawan\KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('/setting', [Karyawan\SettingController::class, 'index'])->name('setting.index');
    Route::get('/kegiatan', [Karyawan\KegiatanController::class, 'index'])->name('kegiatan.index');
});