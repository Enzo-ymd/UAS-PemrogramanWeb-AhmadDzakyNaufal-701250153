<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

Route::get('/', [KasirController::class, 'index'])->name('kasir.index');
Route::post('/barang', [KasirController::class, 'store'])->name('barang.store');
Route::delete('/barang/{kode}', [KasirController::class, 'destroy'])->name('barang.destroy');
Route::post('/hitung', [TransaksiController::class, 'proses'])->name('transaksi.proses');
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::post('/laporan/reset', [LaporanController::class, 'reset'])->name('laporan.reset');