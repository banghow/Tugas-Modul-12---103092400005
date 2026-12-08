<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PegawaiController::class, 'index'])->name('home');
Route::get('/tambah', [PegawaiController::class, 'createView'])->name('pegawai.createView');
Route::post('/tambah', [PegawaiController::class, 'create'])->name('pegawai.create');
