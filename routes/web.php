<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\HasilController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/hitung', [DashboardController::class, 'hitung'])->name('hitung');

Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);
Route::resource('kriteria', KriteriaController::class)->except(['show']);

Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::get('/penilaian/{mahasiswa}/edit', [PenilaianController::class, 'edit'])->name('penilaian.edit');
Route::put('/penilaian/{mahasiswa}', [PenilaianController::class, 'update'])->name('penilaian.update');

Route::get('/hasil', [HasilController::class, 'index'])->name('hasil.index');
