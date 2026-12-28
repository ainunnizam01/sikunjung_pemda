<?php

use App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\Karyawan;
use App\Http\Controllers\Api\Pemohon;
use App\Http\Controllers\Api\SyncController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoint Tugas T3 (tetap dipertahankan)
Route::post('/books/sync', [SyncController::class, 'sync']);
Route::get('/sync-logs', [SyncController::class, 'logs']);
Route::apiResource('books', BookController::class);

// Endpoint SI Kunjung Pemda (Web + API CRUD)
Route::middleware('web')->prefix('v1')->name('api.v1.')->group(function () {
    // Pemohon
    Route::middleware(['auth', 'role:pemohon'])->prefix('pemohon')->name('pemohon.')->group(function () {
        Route::apiResource('kunjungan', Pemohon\KunjunganController::class)
            ->parameters(['kunjungan' => 'kunjungan']);
    });

    // Admin
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::apiResource('karyawan', Admin\KaryawanController::class)
            ->parameters(['karyawan' => 'karyawan']);
        Route::apiResource('kunjungan', Admin\KunjunganController::class)
            ->only(['index', 'show', 'update', 'destroy'])
            ->parameters(['kunjungan' => 'kunjungan']);
        Route::apiResource('setting-kunjungan', Admin\SettingKunjunganController::class)
            ->parameters(['setting-kunjungan' => 'setting_kunjungan']);
        Route::apiResource('kegiatan', Admin\KegiatanController::class)
            ->parameters(['kegiatan' => 'kegiatan']);
    });

    // Karyawan
    Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
        Route::apiResource('kunjungan', Karyawan\KunjunganController::class)
            ->only(['index', 'show', 'update'])
            ->parameters(['kunjungan' => 'kunjungan']);
        Route::apiResource('kegiatan', Karyawan\KegiatanController::class)
            ->parameters(['kegiatan' => 'kegiatan']);
        Route::apiResource('setting', Karyawan\SettingController::class)
            ->parameters(['setting' => 'setting']);
    });
});