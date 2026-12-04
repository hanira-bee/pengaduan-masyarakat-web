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

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
 