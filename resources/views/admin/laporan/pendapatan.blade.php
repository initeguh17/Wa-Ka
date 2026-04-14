@extends('layouts.admin')
@section('title', 'Laporan Pendapatan')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-money-bill-wave text-green-600"></i> Laporan Pendapatan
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

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 text-sm">
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Transaksi Selesai</div>
            <div class="text-xl font-semibold">{{ $totalTransaksi }}</div>
        </div>
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Total Item Terjual</div>
            <div class="text-xl font-semibold">{{ $totalItemTerjual }}</div>
        </div>
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Omzet Total</div>
            <div class="text-lg font-semibold">
                Rp {{ number_format($omzetTotal, 0, ',', '.') }}
            </div>
        </div>
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Pendapatan Admin</div>
            <div class="text-lg font-semibold text-emerald-700">
                Rp {{ number_format($pendapatanAdmin, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Tombol Export --}}
    <div class="flex gap-3 mb-4">
        <a href="{{ route('admin.laporan.pendapatan-pdf', ['from' => $from, 'to' => $to]) }}"
           class="px-4 py-2 bg-red-600 text-white rounded shadow text-sm">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>

    {{-- Tabel Per Transaksi --}}
    <div class="overflow-auto rounded border">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-xs">
                <tr>
                    <th class="p-2 border w-10">No</th>
                    <th class="p-2 border">Tanggal</th>
                    <th class="p-2 border">Pelanggan</th>
                    <th class="p-2 border text-center">Jumlah Item</th>
                    <th class="p-2 border text-right">Omzet Order</th>
                    <th class="p-2 border text-right">Pendapatan Admin</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp

                @forelse($orders as $order)
                    @php
                        $jumlahItem  = $order->items->sum('quantity');
                        $omzetOrder  = 0;
                        $pendapatanOrderAdmin = 0;

                        foreach ($order->items as $item) {
                            $subtotal = $item->harga * $item->quantity;
                            $omzetOrder += $subtotal;

                            if ($item->product_type === 'admin') {
                                $pendapatanOrderAdmin += $subtotal;
                            } else {
                                $hargaAwal = optional($item->productSupplier)->harga_awal ?? 0;
                                $margin    = ($item->harga - $hargaAwal) * $item->quantity;
                                $pendapatanOrderAdmin += $margin;
                            }
                        }
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border text-center">{{ $i++ }}</td>
                        <td class="p-2 border">
                            {{ $order->created_at->format('d/m/Y') }}
                        </td>
                        <td class="p-2 border">
                            {{ optional($order->user)->nama ?? '-' }}
                        </td>
                        <td class="p-2 border text-center">{{ $jumlahItem }}</td>
                        <td class="p-2 border text-right">
                            Rp {{ number_format($omzetOrder, 0, ',', '.') }}
                        </td>
                        <td class="p-2 border text-right font-semibold text-emerald-700">
                            Rp {{ number_format($pendapatanOrderAdmin, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            Tidak ada transaksi selesai untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
