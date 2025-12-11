<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guru\GuruController;
use App\Http\Controllers\Guru\EvaluasiController;
use App\Http\Controllers\Guru\RPPController;
use App\Http\Controllers\Guru\JadwalController;
use App\Http\Controllers\Guru\PresensiGuruController;
use App\Http\Controllers\Guru\PresensiSiswaController;
use App\Http\Controllers\Guru\MateriController;
use App\Http\Controllers\Guru\KuisController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Guru Routes
    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
        Route::get('/rpp', [RPPController::class, 'index'])->name('rpp');
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal');
        Route::get('/presensi-guru', [PresensiGuruController::class, 'index'])->name('presensi-guru');
        Route::get('/presensi-siswa', [PresensiSiswaController::class, 'index'])->name('presensi-siswa');
        Route::get('/materi', [MateriController::class, 'index'])->name('materi');
        Route::get('/kuis', [KuisController::class, 'index'])->name('kuis');
        
        // Evaluasi Routes
        Route::prefix('evaluasi')->name('evaluasi.')->group(function () {
            Route::get('/', [EvaluasiController::class, 'index'])->name('index');
            Route::get('/rubrik', [EvaluasiController::class, 'rubrik'])->name('rubrik');
            Route::get('/lembar-penilaian', [EvaluasiController::class, 'lembarPenilaian'])->name('lembar-penilaian');
        });
    });
});
