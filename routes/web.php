<?php

use App\Http\Controllers\KasController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\PapanJadwalController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PapanJadwalController::class, 'index'])->name('papan');
