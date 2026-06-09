<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListBukuController; // Import Controller-nya[cite: 1]

Route::get('/', function () {
    return view('welcome');
});

// Membuat route GET pada path /listbuku yang memanggil method 'show'[cite: 1]
Route::get('/listbuku', [ListBukuController::class, 'show']);
Route::post('/listbuku', [ListBukuController::class, 'simpan'])->name('buku.simpan');
// Route untuk memproses fungsi delete berdasarkan id[cite: 4]
Route::delete('/listbuku/{id}', [ListBukuController::class, 'delete'])->name('buku.delete');

// Route tantangan: Menuju page/view form update dan memprosesnya[cite: 4]
Route::get('/listbuku/edit/{id}', [ListBukuController::class, 'edit'])->name('buku.edit');
Route::put('/listbuku/{id}', [ListBukuController::class, 'update'])->name('buku.update');