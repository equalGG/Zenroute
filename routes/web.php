<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ZenController;

// Rute untuk Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Sudah login, TAPI belum tentu verifikasi email
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'verifyNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Sudah login DAN sudah verifikasi email
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
    Route::get('/tracking', [JadwalController::class, 'tracking'])->name('jadwal.tracking');
    Route::patch('/jadwal/{id}/status', [JadwalController::class, 'toggleStatus'])->name('jadwal.toggleStatus');
    Route::patch('/jadwal/{id}/waktu', [JadwalController::class, 'updateWaktu'])->name('jadwal.updateWaktu');
    Route::get('/pengaturan', [ProfileController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/profil', [ProfileController::class, 'updateProfile'])->name('pengaturan.profile');
    Route::put('/pengaturan/password', [ProfileController::class, 'updatePassword'])->name('pengaturan.password');
    Route::post('/kustomisasi', [App\Http\Controllers\KustomisasiController::class, 'store'])->name('kustomisasi.store');
    Route::put('/kustomisasi/{id}', [App\Http\Controllers\KustomisasiController::class, 'update'])->name('kustomisasi.update');
    Route::delete('/kustomisasi/{id}', [App\Http\Controllers\KustomisasiController::class, 'destroy'])->name('kustomisasi.destroy');
    Route::get('/panduan', function () {
        return view('panduan');
    })->name('panduan');

    // Rute untuk Zen Mode
    Route::get('/mode-zen', [ZenController::class, 'index'])->name('zen.index');
    Route::put('/mode-zen/pengaturan', [ZenController::class, 'updateSetting'])->name('zen.updateSetting');
    Route::post('/mode-zen/toggle', [ZenController::class, 'toggleStatus'])->name('zen.toggleStatus');
    Route::post('/mode-zen/situs', [ZenController::class, 'storeSite'])->name('zen.storeSite');
    Route::delete('/mode-zen/situs/{id}', [ZenController::class, 'destroySite'])->name('zen.destroySite');
});