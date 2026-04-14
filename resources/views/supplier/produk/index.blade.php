@extends('layouts.supplier')
@section('title', 'Produk Saya')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">Daftar Produk Saya</h1>
        <a href="{{ route('supplier.produk.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            <i class="fa fa-plus"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border text-sm">
            <thead class="bg-gray-100">
                <tr class="text-left">
                    <th class="p-2 border">No</th>
                    <th class="p-2 border">Gambar</th>
                    <th class="p-2 border">Nama Produk</th>
                    <th class="p-2 border">Harga Awal</th>
                    <th class="p-2 border">Stok</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $key => $item)
                <tr>
                    <td class="p-2 border">{{ $key+1 }}</td>
                    <td class="p-2 border">
                        @if($item->gambar)
                            <img src="{{ asset('storage/'.$item->gambar) }}" class="h-12 w-12 object-cover rounded">
                        @else
                            <span class="text-gray-400">Tidak ada</span>
                        @endif
                    </td>
                    <td class="p-2 border font-medium">{{ $item->nama }}</td>
                    <td class="p-2 border">Rp{{ number_format($item->harga_awal, 0, ',', '.') }}</td>
                    <td class="p-2 border">{{ $item->stok }}</td>
                    <td class="p-2 border">
                        @if($item->status == 'disetujui')
                            <span class="text-green-600 font-semibold">Disetujui</span>
                        @elseif($item->status == 'ditolak')
                            <span class="text-red-600 font-semibold">Ditolak</span>
                        @else
                            <span class="text-yellow-600 font-semibold">Menunggu</span>
                        @endif
                    </td>
                    <td class="p-2 border text-center space-x-2">
                        <a href="{{ route('supplier.produk.edit', $item->id) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('supplier.produk.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center p-4 text-gray-500">Belum ada produk</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
