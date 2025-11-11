<?php

use App\Http\Controllers\penjualController;
use App\Http\Controllers\makananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.dashboard');
})->name('home.dashboard');

Route::resource('penjual', penjualController::class);
Route::resource('barang', \App\Http\Controllers\barangController::class);
Route::resource('makanan', makananController::class);
Route::resource('user', \App\Http\Controllers\UserController::class);
Route::resource('penjualan', \App\Http\Controllers\penjualanController::class);
Route::post('penjualan/bayar/{id}', [\App\Http\Controllers\penjualanController::class, 'bayar'])->name('penjualan.bayar');
Route::resource('detailpenjualan', \App\Http\Controllers\detailpenjualanController::class);
Route::get('detailpenjualan/{id}/struk', [\App\Http\Controllers\StrukController::class, 'show'])->name('detailpenjualan.struk');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
