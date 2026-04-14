@extends('layouts.admin')
@section('title', 'Laporan Produk Terjual')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-box-open text-green-600"></i> Laporan Produk Terjual
    </h1>

    {{-- Filter --}}
    <form method="GET" class="p-4 bg-gray-50 border rounded mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium mb-1">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}"
                       class="w-full p-2 border rounded">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}"
                       class="w-full p-2 border rounded">
            </div>

            <div class="flex items-end">
                <button class="px-4 py-2 bg-green-600 text-white rounded shadow w-full">
                    Filter
                </button>
            </div>

        </div>
    </form>

    {{-- Tombol Export --}}
    <div class="flex gap-3 mb-4">
        <a href="{{ route('admin.laporan.produk_terjual-pdf', ['from' => $from, 'to' => $to]) }}"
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
                    <th class="p-2 border">Tgl Transaksi</th>
                    <th class="p-2 border">Nama Produk</th>
                    <th class="p-2 border text-center">Asal</th>
                    <th class="p-2 border text-center">Qty</th>
                    <th class="p-2 border text-right">Harga</th>
                    <th class="p-2 border text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $totalSemua = 0; @endphp

                @forelse($items as $i => $item)
                    @php
                        $orderDate = optional($item->order)->created_at;
                        $namaProduk = $item->product_type === 'admin'
                            ? optional($item->productAdmin)->nama
                            : optional($item->productSupplier)->nama;

                        $asal = $item->product_type === 'admin' ? 'Admin' : 'Supplier';

                        $subtotal = $item->harga * $item->quantity;
                        $totalSemua += $subtotal;
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border text-center">{{ $i + 1 }}</td>
                        <td class="p-2 border">
                            {{ $orderDate ? $orderDate->format('d/m/Y') : '-' }}
                        </td>
                        <td class="p-2 border">
                            {{ $namaProduk ?? 'Produk sudah dihapus' }}
                        </td>
                        <td class="p-2 border text-center">
                            <span class="px-2 py-1 text-xs rounded
                                {{ $asal == 'Admin' ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ $asal }}
                            </span>
                        </td>
                        <td class="p-2 border text-center">{{ $item->quantity }}</td>
                        <td class="p-2 border text-right">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>
                        <td class="p-2 border text-right font-semibold">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500">
                            Tidak ada data produk terjual untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-gray-100 font-semibold">
                    <td class="p-2 border text-right" colspan="6">Total Pendapatan</td>
                    <td class="p-2 border text-right">
                        Rp {{ number_format($totalSemua, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

</div>
@endsection
