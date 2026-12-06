<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Pengaduan;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PengaduanController;




// halaman pengguna
Route::get('/', [PenggunaController::class, 'index'])->name('index');
Route::post('/index.store', [PenggunaController::class, 'store'])->name('index.store');
Route::get('/index.store', [PengaduanController::class, 'store'])->name('index.store');

// halaman pengaduan
Route::get('/pengaduan', [PengaduanController::class, 'pengaduan'])->name('pengaduan');
Route::post('/pengaduan.store', [PengaduanController::class, 'store'])->name('pengaduan.store');

Auth::routes();
Route::get('/home', [PenggunaController::class, 'index'])->name('home');

// pengaduan
Route::get('/home.create', [HomeController::class, 'create'])->name('home.create');
Route::post('/home.store', [HomeController::class, 'store'])->name('home.store');

// login (hanya admin yang bisa login)
// Route::get('/', function () {
//     return view('auth.login');
// });

// admin dashboard
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
 