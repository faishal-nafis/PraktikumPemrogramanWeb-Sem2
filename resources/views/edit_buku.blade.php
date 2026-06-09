@extends('app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-slate-200 mt-10">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-2xl font-bold text-slate-800">Edit Data Buku</h2>
    </div>

    <!-- Form action menuju route update menggunakan method PUT -->
    <form method="POST" action="{{ route('buku.update', $buku->id) }}">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label for="judul" class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                <!-- Value diisi dengan data lama dari database -->
                <input type="text" id="judul" name="judul" value="{{ $buku->judul }}" required class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            
            <div>
                <label for="stok" class="block text-sm font-medium text-slate-700 mb-1">Stok Tersedia</label>
                <input type="number" id="stok" name="stok" value="{{ $buku->stok }}" required min="1" class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ $buku->deskripsi }}</textarea>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-3">
            <a href="/listbuku" class="bg-slate-500 text-white py-2 px-6 rounded-lg text-sm font-semibold shadow-sm hover:bg-slate-600 transition">Batal</a>
            <button type="submit" class="bg-yellow-500 text-white py-2 px-6 rounded-lg text-sm font-semibold shadow-sm hover:bg-yellow-600 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection