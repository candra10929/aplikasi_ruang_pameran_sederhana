<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Login_Signup\Signup;
use App\Http\Controllers\Login_Signup\Login;

Route::get('/', LandingController::class)->name('landing');
Route::get('/daftar', fn () => redirect()->route('landing'))->name('register');

//Halaman Login & Signup
Route::get('/login', function () {
    return view('Login.Login');
});

Route::get('/signup', function () {
    return view('Login.Signup');
});

Route::post('/signup', [Signup::class, 'store']);
Route::post('/login', [Login::class, 'login']);
