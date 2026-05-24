<!-- resources/views/list_buku.blade.php -->
@extends('app')

@section('content')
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
            </tbody>
        </table>
    </div>
    
</div>
@endsection