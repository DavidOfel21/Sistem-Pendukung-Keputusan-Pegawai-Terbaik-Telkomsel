<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

// Root diarahkan langsung ke Dashboard
Route::get('/', [PegawaiController::class, 'dashboard'])->name('dashboard');

// CRUD Pegawai
Route::resource('pegawai', PegawaiController::class);

// Update transaksi Pegawai
Route::post('pegawai/{pegawai}/update-transaksi', [PegawaiController::class, 'updateTransaksi'])->name('nilai.updateTransaksi');