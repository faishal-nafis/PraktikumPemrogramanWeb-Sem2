@extends('app')

@section('content')
<!-- Form Input Buku Baru -->
<div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200 mb-8">
    <div class="mb-4 border-b border-slate-200 pb-2">
        <h2 class="text-xl font-bold text-slate-800">Input Buku Baru</h2>
    </div>

    <!-- Menampilkan pesan sukses dari controller -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form action menuju route buku.simpan[cite: 2] -->
    <form method="POST" action="{{ route('buku.simpan') }}">
        <!-- Wajib ditambahkan agar terhindar dari error page expired[cite: 2] -->
        @csrf 
        
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div>
                <label for="judul" class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                <!-- Input type text untuk Judul/Nama[cite: 2] -->
                <input type="text" id="judul" name="judul" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            
            <div>
                <label for="stok" class="block text-sm font-medium text-slate-700 mb-1">Stok Tersedia</label>
                <!-- Input type number untuk Stok/Harga[cite: 2] -->
                <input type="number" id="stok" name="stok" required min="1" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2 lg:col-span-3">
                <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
                <!-- Textarea untuk deskripsi[cite: 2] -->
                <textarea id="deskripsi" name="deskripsi" rows="3" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"></textarea>
            </div>
        </div>

        <div class="mt-4 flex justify-end">
            <!-- Tombol submit[cite: 2] -->
            <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-lg text-sm font-semibold shadow-sm hover:bg-blue-700 transition duration-150 ease-in-out">
                Simpan Buku
            </button>
        </div>
    </form>
</div>

<!-- Tabel Daftar Buku (Kode yang sama dengan Praktikum 8) -->
<div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
    <div class="flex justify-between items-center mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-2xl font-bold text-slate-800">Daftar Buku Perpustakaan</h2>
        <span class="bg-blue-600 text-white py-2 px-4 rounded-lg text-sm font-semibold shadow-sm">
            Total: {{ count($judul) }} Buku
        </span>
    </div>

    <div class="overflow-x-auto rounded-lg border border-slate-200">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-800 text-white text-sm uppercase tracking-wider">
                    <th class="py-4 px-6 font-semibold w-16 text-center">No</th>
                    <th class="py-4 px-6 font-semibold w-1/4">Judul Buku</th>
                    <th class="py-4 px-6 font-semibold w-1/2">Deskripsi</th>
                    <th class="py-4 px-6 font-semibold text-center">Stok</th>
                </tr>
            </thead>
            <tbody class="text-slate-700 text-sm">
                @if(isset($judul) && count($judul) > 0)
                    @foreach ($judul as $index => $item)
                    <tr class="border-b border-slate-200 hover:bg-slate-50 transition duration-150 ease-in-out">
                        <td class="py-4 px-6 text-center text-slate-500">{{ $index + 1 }}</td>
                        <td class="py-4 px-6 font-semibold text-slate-800">{{ $item }}</td>
                        <td class="py-4 px-6 text-slate-600 leading-relaxed">{{ $desc[$index] }}</td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-block py-1 px-3 rounded-full text-xs font-bold border 
                                {{ $stok[$index] > 10 ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-red-100 text-red-700 border-red-200' }}">
                                {{ $stok[$index] }} Tersedia
                            </span>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="py-4 px-6 text-center text-slate-500">Belum ada data buku.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection