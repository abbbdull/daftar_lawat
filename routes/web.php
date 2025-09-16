<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PendaftaranKonselingController;
// Redirect default ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// 🔹 Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// 🔹 Register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// 🔹 Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::post('/daftar-konseling', [PendaftaranKonselingController::class, 'store'])
    ->name('daftar.konseling');

// 🔹 Dashboard (wajib login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('auth.dashboard'); // File: resources/views/auth/dashboard.blade.php
    })->name('dashboard');
});
