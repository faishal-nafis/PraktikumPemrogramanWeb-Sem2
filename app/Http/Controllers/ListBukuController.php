<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class ListBukuController extends Controller
{
    public function show()
    {
        $data = Buku::get();

        // DEKLARASIKAN ARRAY KOSONG DI SINI AGAR AMAN JIKA DATABASE KOSONG
        $judul = [];
        $desc = [];
        $stok = [];

        foreach ($data as $buku) {
            $judul[] = $buku->judul; 
            $desc[] = $buku->deskripsi;
            $stok[] = $buku->stok;
        }

        return view('list_buku', compact('judul', 'desc', 'stok'));
    }

    public function simpan(Request $request)
    {
        $buku = new Buku;
        $buku->judul = $request->input('judul');
        $buku->deskripsi = $request->input('deskripsi');
        $buku->stok = $request->input('stok');

        $buku->save(); 

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }
}