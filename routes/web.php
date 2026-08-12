<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BprController;

Route::get('/', [BprController::class, 'beranda'])->name('beranda');
Route::get('/produk', [BprController::class, 'produk'])->name('produk');
Route::get('/berita', [BprController::class, 'berita'])->name('berita');
Route::get('/lokasi', [BprController::class, 'lokasi'])->name('lokasi');
Route::get('/laporan', [BprController::class, 'laporan'])->name('laporan');
