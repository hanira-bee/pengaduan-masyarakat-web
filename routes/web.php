<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Pengaduan;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PengaduanController;

// index
Route::get('/', [PenggunaController::class, 'index'])->name('index');
Route::post('/pengguna/store', [PenggunaController::class, 'store'])->name('pengguna.store');
Route::post('/pengaduan/store', [PengaduanController::class, 'store'])->name('pengaduan.store');

// login & logout
Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/login', [AuthController::class, 'loginAdmin'])->name('login.admin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// dashboard
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

// Auth::routes();
// Route::get('/home', [PenggunaController::class, 'index'])->name('home');

// pengaduan
// Route::get('/home.create', [HomeController::class, 'create'])->name('home.create');
// Route::post('/home.store', [HomeController::class, 'store'])->name('home.store');

// login (hanya admin yang bisa login)
// Route::get('/', function () {
//     return view('auth.login');
// });

// admin dashboard

 