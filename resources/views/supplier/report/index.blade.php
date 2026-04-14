@extends('layouts.supplier')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2 text-emerald-800">
        <i class="fa-solid fa-file-invoice"></i> Laporan Penjualan Supplier
    </h1>

    {{-- Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="p-4 rounded-xl bg-emerald-700 text-white">
            <p class="text-sm text-emerald-100">Total Pesanan</p>
            <h2 class="text-2xl font-bold mt-1">{{ $totalOrders }}</h2>
        </div>

        <div class="p-4 rounded-xl bg-emerald-600 text-white">
            <p class="text-sm text-emerald-100">Produk Terjual</p>
            <h2 class="text-2xl font-bold mt-1">{{ $totalSales }}</h2>
        </div>

        <div class="p-4 rounded-xl bg-teal-600 text-white">
            <p class="text-sm text-emerald-100">Total Pendapatan</p>
            <h2 class="text-2xl font-bold mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        </div>
    </div>

    {{-- Daftar Penjualan Detail --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-100 rounded-lg">
            <thead class="bg-emerald-700 text-white">
                <tr>
                    <th class="py-2 px-3 text-left">#</th>
                    <th class="py-2 px-3 text-left">Nama Produk</th>
                    <th class="py-2 px-3 text-left">Jumlah</th>
                    <th class="py-2 px-3 text-left">Harga Satuan</th>
                    <th class="py-2 px-3 text-left">Total</th>
                    <th class="py-2 px-3 text-left">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orderItems as $i => $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-2 px-3">{{ $i + 1 }}</td>
                        <td class="py-2 px-3">{{ $item->productSupplier->nama ?? '-' }}</td>
                        <td class="py-2 px-3">{{ $item->quantity }}</td>
                        <td class="py-2 px-3">Rp {{ number_format($item->productSupplier->harga_awal, 0, ',', '.') }}</td>
                        <td class="py-2 px-3">Rp {{ number_format($item->productSupplier->harga_awal * $item->quantity, 0, ',', '.') }}</td>
                        <td class="py-2 px-3">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-gray-500">
                            Belum ada transaksi penjualan yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
