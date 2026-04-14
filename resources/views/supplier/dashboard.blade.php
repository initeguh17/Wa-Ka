@extends('layouts.supplier')
@section('title', 'Dashboard Supplier')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- Header --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800 flex items-center gap-2">
                <i class="fa fa-chart-line text-emerald-600"></i>
                Dashboard Supplier
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan produk dan penjualan Anda di Warung Kaum.
            </p>
        </div>

        {{-- Info singkat supplier --}}
        <div class="text-sm text-right">
            <div class="font-semibold text-gray-700">
                {{ auth()->user()->name ?? 'Supplier' }}
            </div>
            <div class="text-gray-500">
                {{ auth()->user()->email ?? '' }}
            </div>
        </div>
    </div>

    {{-- Kartu Statistik Utama --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        {{-- Total Produk --}}
        <div class="p-4 rounded-xl border bg-white shadow-sm flex items-center gap-4">
            <div class="p-3 rounded-full bg-emerald-100 text-emerald-700">
                <i class="fa fa-box-open"></i>
            </div>
            <div>
                <div class="text-xs text-gray-500">Total Produk</div>
                <div class="text-xl font-semibold">
                    {{ $totalProduk ?? 0 }}
                </div>
                <div class="text-xs text-gray-400 mt-1">
                    Produk aktif yang Anda jual
                </div>
            </div>
        </div>

        {{-- Produk Disetujui --}}
        <div class="p-4 rounded-xl border bg-white shadow-sm flex items-center gap-4">
            <div class="p-3 rounded-full bg-sky-100 text-sky-700">
                <i class="fa fa-check-circle"></i>
            </div>
            <div>
                <div class="text-xs text-gray-500">Produk Disetujui</div>
                <div class="text-xl font-semibold">
                    {{ $produkDisetujui ?? 0 }}
                </div>
                <div class="text-xs text-gray-400 mt-1">
                    Siap tampil ke customer
                </div>
            </div>
        </div>

        {{-- Total Terjual --}}
        <div class="p-4 rounded-xl border bg-white shadow-sm flex items-center gap-4">
            <div class="p-3 rounded-full bg-amber-100 text-amber-700">
                <i class="fa fa-shopping-basket"></i>
            </div>
            <div>
                <div class="text-xs text-gray-500">Total Terjual</div>
                <div class="text-xl font-semibold">
                    {{ $totalTerjual ?? 0 }}
                </div>
                <div class="text-xs text-gray-400 mt-1">
                    Semua produk yang sudah terjual
                </div>
            </div>
        </div>

        {{-- Pendapatan Supplier --}}
        <div class="p-4 rounded-xl border bg-white shadow-sm flex items-center gap-4">
            <div class="p-3 rounded-full bg-emerald-100 text-emerald-700">
                <i class="fa fa-money-bill-wave"></i>
            </div>
            <div>
                <div class="text-xs text-gray-500">Pendapatan</div>
                <div class="text-lg font-semibold text-emerald-700">
                    Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-xs text-gray-400 mt-1">
                    Akumulasi dari harga awal x qty
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik / Ringkasan Penjualan (placeholder) --}}
        <div class="lg:col-span-2 p-4 bg-white border rounded-xl shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                    <i class="fa fa-chart-bar text-emerald-600"></i>
                    Ringkasan Penjualan 7 Hari Terakhir
                </h2>
                <span class="text-xs text-gray-400">
                    (Masih dummy, bisa diisi chart nanti)
                </span>
            </div>

            {{-- Placeholder grafik --}}
            <div class="h-48 flex items-center justify-center border border-dashed rounded-lg text-xs text-gray-400">
                Area grafik penjualan (bisa isi pakai chart.js nanti)
            </div>
        </div>

        {{-- Info stok menipis --}}
        <div class="p-4 bg-white border rounded-xl shadow-sm">
            <h2 class="font-semibold text-gray-800 text-sm flex items-center gap-2 mb-3">
                <i class="fa fa-triangle-exclamation text-amber-500"></i>
                Stok Menipis
            </h2>

            @if(isset($stokMenipis) && count($stokMenipis))
                <ul class="divide-y text-sm">
                    @foreach($stokMenipis as $item)
                        <li class="py-2 flex items-center justify-between">
                            <div>
                                <div class="font-medium text-gray-800">
                                    {{ $item->nama }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    Stok: {{ $item->stok }}
                                </div>
                            </div>
                            <span class="px-2 py-1 text-[11px] rounded-full bg-amber-100 text-amber-700">
                                Segera restok
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-gray-500">
                    Tidak ada produk dengan stok menipis.
                </p>
            @endif
        </div>

    </div>

    {{-- Tabel Pesanan Terbaru --}}
    <div class="mt-6 p-4 bg-white border rounded-xl shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-gray-800 text-sm flex items-center gap-2">
                <i class="fa fa-receipt text-emerald-600"></i>
                Pesanan Terbaru
            </h2>
            <a href="{{ route('supplier.produk.index') ?? '#' }}"
               class="text-xs text-emerald-700 hover:underline">
                Lihat semua pesanan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs md:text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="p-2 border text-left">Tanggal</th>
                        <th class="p-2 border text-left">Customer</th>
                        <th class="p-2 border text-left">Produk</th>
                        <th class="p-2 border text-center">Qty</th>
                        <th class="p-2 border text-right">Pendapatan</th>
                        <th class="p-2 border text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($pesananTerbaru) && count($pesananTerbaru))
                        @foreach($pesananTerbaru as $row)
                            @php
                                // diasumsikan $row punya: created_at, customer_name, product_name, qty, pendapatan, status
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="p-2 border">
                                    {{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y') }}
                                </td>
                                <td class="p-2 border">
                                    {{ $row->customer_name }}
                                </td>
                                <td class="p-2 border">
                                    {{ $row->product_name }}
                                </td>
                                <td class="p-2 border text-center">
                                    {{ $row->qty }}
                                </td>
                                <td class="p-2 border text-right">
                                    Rp {{ number_format($row->pendapatan, 0, ',', '.') }}
                                </td>
                                <td class="p-2 border text-center">
                                    @php
                                        $statusClass = match($row->status) {
                                            'menunggu' => 'bg-gray-100 text-gray-600',
                                            'diproses' => 'bg-amber-100 text-amber-700',
                                            'dikirim'  => 'bg-sky-100 text-sky-700',
                                            'selesai'  => 'bg-emerald-100 text-emerald-700',
                                            'dibatalkan' => 'bg-red-100 text-red-700',
                                            default    => 'bg-gray-100 text-gray-600'
                                        };
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-[11px] {{ $statusClass }}">
                                        {{ ucfirst($row->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="p-3 border text-center text-gray-500">
                                Belum ada pesanan terbaru.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
