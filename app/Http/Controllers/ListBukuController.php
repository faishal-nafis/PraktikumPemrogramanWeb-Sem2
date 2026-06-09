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
        $id_buku = []; // Penampung ID
        $judul = [];
        $desc = [];
        $stok = [];

        foreach ($data as $buku) {
            $id_buku[] = $buku->id; // Ambil ID dari database
            $judul[] = $buku->judul; 
            $desc[] = $buku->deskripsi;
            $stok[] = $buku->stok;
        }

        return view('list_buku', compact('id_buku', 'judul', 'desc', 'stok'));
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

    // Membuat function baru "delete" untuk menghapus data[cite: 4]
    public function delete($id) 
    {
        // Mencari data yang akan di-delete menggunakan where id[cite: 4]
        $buku = Buku::where('id', $id)->first();
        
        // Gunakan if untuk mencegah error apabila data tidak ditemukan[cite: 4]
        if ($buku) {
            $buku->delete(); // Eksekusi operasi hapus[cite: 4]
            // Memberikan respon sukses[cite: 4]
            return redirect()->back()->with('success', 'Buku berhasil dihapus.');
        } else {
            // Memberikan respon error[cite: 4]
            return redirect()->back()->with('error', 'Buku tidak ditemukan.');
        }
    }

    // TANTANGAN EKSTRA: Fungsi menuju view update form[cite: 4]
    public function edit($id)
    {
        $buku = Buku::where('id', $id)->first();
        if (!$buku) {
            return redirect()->route('listbuku')->with('error', 'Buku tidak ditemukan.');
        }
        return view('edit_buku', compact('buku'));
    }

    // TANTANGAN EKSTRA: Fungsi untuk memproses Update[cite: 4]
    public function update(Request $request, $id)
    {
        $buku = Buku::where('id', $id)->first();
        if ($buku) {
            $buku->judul = $request->input('judul');
            $buku->deskripsi = $request->input('deskripsi');
            $buku->stok = $request->input('stok');
            $buku->save();
            return redirect('/listbuku')->with('success', 'Data buku berhasil diperbarui.');
        }
        return redirect('/listbuku')->with('error', 'Gagal memperbarui data.');
    }
}