@extends('layouts.admin')
@section('title', 'Laporan Stok Barang')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-warehouse text-green-600"></i> Laporan Stok Barang
    </h1>

    {{-- Filter --}}
    <form method="GET" class="p-4 bg-gray-50 border rounded mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium mb-1">Jenis Produk</label>
                <select name="jenis" class="w-full p-2 border rounded">
                    <option value="all" {{ $jenis == 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="admin" {{ $jenis == 'admin' ? 'selected' : '' }}>Produk Admin</option>
                    <option value="supplier" {{ $jenis == 'supplier' ? 'selected' : '' }}>Produk Supplier</option>
                </select>
            </div>

            <div class="flex items-end">
                <button class="px-4 py-2 bg-green-600 text-white rounded shadow w-full">
                    Terapkan
                </button>
            </div>

        </div>
    </form>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 text-sm">
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Total Produk</div>
            <div class="text-xl font-semibold">{{ $totalProduk }}</div>
        </div>
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Total Stok</div>
            <div class="text-xl font-semibold">{{ $totalStok }}</div>
        </div>
    </div>

    {{-- Tombol Export --}}
    <div class="flex gap-3 mb-4">
        <a href="{{ route('admin.laporan.stok_barang-pdf', ['jenis' => $jenis]) }}"
           class="px-4 py-2 bg-red-600 text-white rounded shadow text-sm">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>

    {{-- Tabel Data --}}
    <div class="overflow-auto rounded border">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-xs">
                <tr>
                    <th class="p-2 border w-10">No</th>
                    <th class="p-2 border">Nama Barang</th>
                    <th class="p-2 border text-center">Sumber</th>
                    <th class="p-2 border">Kategori</th>
                    <th class="p-2 border text-center w-24">Stok</th>
                    <th class="p-2 border text-center w-32">Status Stok</th>
                    <th class="p-2 border text-right w-32">Harga Jual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $i => $item)
                    @php
                        if ($item->stok <= 0) {
                            $status = 'Habis';
                            $badgeClass = 'bg-red-100 text-red-700';
                        } elseif ($item->stok <= 5) {
                            $status = 'Menipis';
                            $badgeClass = 'bg-yellow-100 text-yellow-700';
                        } else {
                            $status = 'Aman';
                            $badgeClass = 'bg-emerald-100 text-emerald-700';
                        }
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border text-center">{{ $i + 1 }}</td>
                        <td class="p-2 border">{{ $item->nama }}</td>
                        <td class="p-2 border text-center">
                            <span class="px-2 py-1 text-xs rounded
                                {{ $item->sumber == 'Admin' ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ $item->sumber }}
                            </span>
                        </td>
                        <td class="p-2 border">{{ $item->kategori }}</td>
                        <td class="p-2 border text-center font-semibold">{{ $item->stok }}</td>
                        <td class="p-2 border text-center">
                            <span class="px-2 py-1 text-xs rounded {{ $badgeClass }}">
                                {{ $status }}
                            </span>
                        </td>
                        <td class="p-2 border text-right">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500">
                            Tidak ada data stok barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
