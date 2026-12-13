<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route Manajemen Pengguna
    Route::get('/admin/users', function () {
        return view('admin.users.index');
    })->name('admin.users.index');

    // Route Manajemen Mata Kuliah
    Route::get('/admin/mata-kuliah', function () {
        return view('admin.mata_kuliah.index');
    })->name('admin.mata-kuliah.index');

    // Route Manajemen KRS
    Route::get('/admin/krs', function () {
        return view('admin.krs.index');
    })->name('admin.krs.index');
});
