<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;


// Halaman Dashboard
Route::get('/', function () {
    return view('dashboard');
});

// Halaman daftar mahasiswa (READ)
Route::get('/mahasiswa', function () {
    return view('mahasiswa.index');
});

// Halaman tambah mahasiswa (CREATE)
Route::get('/mahasiswa/create', function () {
    return view('mahasiswa.create');
});

// Halaman detail mahasiswa (READ Detail)
Route::get('/mahasiswa/detail', function () {
    return view('mahasiswa.detail');
});

// Halaman edit mahasiswa (UPDATE)
Route::get('/mahasiswa/edit', function () {
    return view('mahasiswa.edit');
});

// Halaman hapus mahasiswa (DELETE)
Route::get('/mahasiswa/delete', function () {
    return view('mahasiswa.delete');
});

// Halaman tampilkan data Faker (Otomatis)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
