<?php

use App\Http\Controllers\KasController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\PapanJadwalController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\VersiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PapanJadwalController::class, 'index'])->name('papan');

Route::post('/versi', [VersiController::class, 'pilih'])->name('versi.pilih');

Route::controller(TugasController::class)->group(function () {
    Route::get('/tugas', 'index')->name('tugas.index');
    Route::get('/tugas/create', 'create')->name('tugas.create');
    Route::post('/tugas', 'store')->name('tugas.store');
    Route::get('/tugas/{tugas}/edit', 'edit')->name('tugas.edit');
    Route::put('/tugas/{tugas}', 'update')->name('tugas.update');
    Route::delete('/tugas/{tugas}', 'destroy')->name('tugas.destroy');
});

Route::controller(MataKuliahController::class)->group(function () {
    Route::get('/mata-kuliah', 'index')->name('mata-kuliah.index');
    Route::get('/mata-kuliah/create', 'create')->name('mata-kuliah.create');
    Route::post('/mata-kuliah', 'store')->name('mata-kuliah.store');
    Route::get('/mata-kuliah/{mataKuliah}/edit', 'edit')->name('mata-kuliah.edit');
    Route::put('/mata-kuliah/{mataKuliah}', 'update')->name('mata-kuliah.update');
    Route::delete('/mata-kuliah/{mataKuliah}', 'destroy')->name('mata-kuliah.destroy');
    Route::post('/mata-kuliah/{mataKuliah}/jadwal', 'storeJadwal')->name('mata-kuliah.jadwal.store');
    Route::delete('/mata-kuliah/{mataKuliah}/jadwal/{jadwal}', 'destroyJadwal')->name('mata-kuliah.jadwal.destroy');
});

Route::middleware('versi.v2')->controller(PengumumanController::class)->group(function () {
    Route::get('/pengumuman', 'index')->name('pengumuman.index');
    Route::post('/pengumuman', 'store')->name('pengumuman.store');
    Route::post('/pengumuman/{pengumuman}/pin', 'pin')->name('pengumuman.pin');
    Route::delete('/pengumuman/{pengumuman}', 'destroy')->name('pengumuman.destroy');
});

Route::middleware('versi.v2')->controller(KelompokController::class)->group(function () {
    Route::get('/kelompok', 'index')->name('kelompok.index');
    Route::post('/kelompok', 'bagi')->name('kelompok.bagi');
    Route::post('/kelompok/simpan', 'simpan')->name('kelompok.simpan');
    Route::delete('/kelompok/{pembagianKelompok}', 'destroy')->name('kelompok.destroy');
});

Route::middleware('versi.v2')->controller(MahasiswaController::class)->group(function () {
    Route::get('/mahasiswa', 'index')->name('mahasiswa.index');
    Route::get('/mahasiswa/create', 'create')->name('mahasiswa.create');
    Route::post('/mahasiswa', 'store')->name('mahasiswa.store');
    Route::get('/mahasiswa/{mahasiswa}/edit', 'edit')->name('mahasiswa.edit');
    Route::put('/mahasiswa/{mahasiswa}', 'update')->name('mahasiswa.update');
    Route::delete('/mahasiswa/{mahasiswa}', 'destroy')->name('mahasiswa.destroy');
});

Route::middleware('versi.v2')->controller(KasController::class)->group(function () {
    Route::get('/kas', 'index')->name('kas.index');
    Route::post('/kas', 'store')->name('kas.store');
    Route::delete('/kas/{transaksiKas}', 'destroy')->name('kas.destroy');
});
