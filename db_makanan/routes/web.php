<?php

use App\Http\Controllers\penjualController;
use App\Http\Controllers\penjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.dashboard');
});

Route::resource('penjual', penjualController::class);
Route::resource('penjualan', penjualanController::class);

