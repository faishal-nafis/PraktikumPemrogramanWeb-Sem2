<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku; // Memanggil model Buku yang sudah dibuat sebelumnya

class ListBukuController extends Controller
{
    // Membuat method show() untuk menarik data dari database
    public function show()
    {
        // Menarik seluruh data dari tabel tblbuku[cite: 1]
        $data = Buku::get();

        // Melakukan looping untuk memecah data ke dalam array masing-masing[cite: 1]
        foreach ($data as $buku) {
            $judul[] = $buku->judul; // Di modul tertulis $nama = $produk->nama, kita sesuaikan jadi array $judul[] agar bisa dilooping di view
            $desc[] = $buku->deskripsi;
            $stok[] = $buku->stok;
        }

        // Mengirimkan array judul, desc, dan stok ke view bernama 'list_buku'[cite: 1]
        return view('list_buku', compact('judul', 'desc', 'stok'));
    }
}