<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Pengaduan;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;


// login
Route::get('/', function () {
    return view('auth.login');
});

// home pengguna
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/home.create', [HomeController::class, 'create'])->name('home.create');
Route::post('/home.store', [HomeController::class, 'store'])->name('home.store');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
 