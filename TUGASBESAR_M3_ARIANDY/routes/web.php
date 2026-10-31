<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\SupplierController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::resource('penerbit', PenerbitController::class);

Route::resource('supplier', SupplierController::class);

// Halaman sementara untuk modul anggota kelompok lain.
Route::view('/buku', 'placeholder', [
    'judul' => 'Data Buku',
    'deskripsi' => 'Modul Data Buku dikerjakan oleh Individu A.',
])->name('buku.placeholder');

Route::view('/anggota', 'placeholder', [
    'judul' => 'Data Anggota',
    'deskripsi' => 'Modul Data Anggota dikerjakan oleh Individu B.',
])->name('anggota.placeholder');