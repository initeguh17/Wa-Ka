@extends('layouts.admin')
@section('title', 'Data Produk')

@section('content')
<div class="p-6 bg-white rounded shadow">
    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-semibold">Daftar Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded mb-3">{{ session('success') }}</div>
    @endif

    <table class="w-full text-sm border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">#</th>
                <th class="p-2 border">Nama</th>
                <th class="p-2 border">Harga</th>
                <th class="p-2 border">Stok</th>
                <th class="p-2 border">Kategori</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Promo Aktif</th>
                <th class="p-2 border text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr>
                    <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                    <td class="p-2 border">{{ $p->nama }}</td>
                    <td class="p-2 border">Rp{{ number_format($p->harga,0,',','.') }}</td>
                    <td class="p-2 border">{{ $p->stok }}</td>
                    <td class="p-2 border">{{ $p->kategori }}</td>

                    {{-- Status Produk --}}
                    <td class="p-2 border text-center">
                        <span class="px-2 py-1 rounded text-white {{ $p->status == 'aktif' ? 'bg-green-500' : 'bg-gray-400' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>

                    {{-- Promo Aktif --}}
                    <td class="p-2 border text-center">
                        @if($p->promo && $p->promo->is_active)
                            <span class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">Aktif</span>
                        @elseif($p->promo)
                            <span class="bg-gray-400 text-white px-2 py-1 rounded text-xs">Tidak Aktif</span>
                        @else
                            <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded text-xs">-</span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td class="p-2 border text-center space-x-1">
                        <a href="{{ route('admin.products.show', $p->id) }}" class="text-blue-600 hover:underline">Detail</a>
                        <a href="{{ route('admin.products.edit', $p->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4 text-gray-500">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
