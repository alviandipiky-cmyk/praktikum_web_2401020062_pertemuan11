<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// Halaman utama Laravel
Route::get('/', function () {
    return view('welcome');
});

// Halaman daftar buku
Route::get('/buku', [BukuController::class, 'index']);

// Halaman detail buku
Route::get('/buku/{kode}', [BukuController::class, 'show']);
