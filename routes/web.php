<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgdiController;
use App\Http\Controllers\PribadiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\HomeController;

// ✅ Route Home dengan nama 'home.index'
Route::get('/', [HomeController::class, 'index'])->name('home.index');

// CRUD Progdi
Route::resource('progdi', ProgdiController::class);

// CRUD Pribadi
Route::resource('pribadi', PribadiController::class);

// 📌 ROUTE DAFTAR — HARUS DIATAS RESOURCE MAHASISWA
Route::get('/mahasiswa/daftar/{id_pribadi}', 
    [MahasiswaController::class, 'daftar']
)->name('mahasiswa.daftar');

// SEARCH
Route::get('/mahasiswa/search', 
    [MahasiswaController::class, 'search']
)->name('search');

// RESOURCE Mahasiswa (show dihapus)
Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);