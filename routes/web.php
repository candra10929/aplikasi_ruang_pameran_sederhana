<?php

use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryaController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Login_Signup\Login;
use App\Http\Controllers\Login_Signup\Signup;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AkunController;

// Landing page (belum login). Kalau sudah login langsung ke dashboard.
Route::get('/', LandingController::class)->name('landing');
Route::redirect('/daftar', '/signup');

// Halaman Login & Signup (hanya untuk yang BELUM login)
Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('Login.Login'))->name('login');
    Route::post('/login', [Login::class, 'login'])->name('login.proses');

    Route::get('/signup', fn() => view('Login.Signup'))->name('register');
    Route::post('/signup', [Signup::class, 'store'])->name('register.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [Login::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Karya. Upload hanya untuk level mahasiswa.
    Route::middleware('level:mahasiswa')->group(function () {
        Route::get('/unggah', [KaryaController::class, 'create'])->name('karya.create');
        Route::post('/karya', [KaryaController::class, 'store'])->name('karya.store');
    });
    Route::get('/karya/{karya}', [KaryaController::class, 'show'])->name('karya.show');
    Route::delete('/karya/{karya}', [KaryaController::class, 'destroy'])->name('karya.destroy');

    /*
     * SEMENTARA: nama route di bawah ini dipanggil oleh view (navbar, kartu karya,
     * halaman detail) tapi fiturnya belum digabung. Supaya halaman tidak error,
     * semuanya diarahkan balik dengan pesan. Ganti dengan controller aslinya nanti
     * (ProfilController, Admin\AkunController).
     */
    $belumTersedia = fn() => back(fallback: route('dashboard'))->with('galat', 'Fitur ini belum tersedia.');

    // Like & komentar
    Route::post('/karya/{karya}/like', [KaryaController::class, 'like'])->name('karya.like');
    Route::post('/karya/{karya}/komentar', [KaryaController::class, 'komentarStore'])->name('komentar.store');
    Route::delete('/komentar/{komentar}', [KaryaController::class, 'komentarDestroy'])->name('komentar.destroy');

    // Profil
    Route::middleware('level:mahasiswa')->group(function () {
        Route::get('/profil', [ProfilController::class, 'saya'])->name('profil');
        Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::post('/karya/{karya}/pin', [ProfilController::class, 'pin'])->name('karya.pin');
    });

    // Lihat profil orang lain (dibatasi di controller: hanya profil mahasiswa)
    Route::get('/profil/{akun}', [ProfilController::class, 'lihat'])->name('profil.lihat');

    // Pengaturan Akun (username, deskripsi/bio, password)
    Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::middleware('level:admin')->prefix('admin')->name('admin.')->group(function () use ($belumTersedia) {
        Route::get('/akun', [AkunController::class, 'index'])->name('akun');
        Route::resource('akun', AkunController::class)->except(['index', 'show']);
        Route::get('/log', [LogController::class, 'index'])->name('log');
        Route::get('/log/export', [LogController::class, 'export'])->name('log.export');
    });
});