<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListBukuController; // Import Controller-nya[cite: 1]

Route::get('/', function () {
    return view('welcome');
});

// Membuat route GET pada path /listbuku yang memanggil method 'show'[cite: 1]
Route::get('/listbuku', [ListBukuController::class, 'show']);
Route::post('/listbuku', [ListBukuController::class, 'simpan'])->name('buku.simpan');