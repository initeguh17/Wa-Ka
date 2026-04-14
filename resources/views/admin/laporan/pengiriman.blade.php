@extends('layouts.admin')
@section('title', 'Laporan Pengiriman')

@section('content')
<div class="p-6 bg-white rounded shadow max-w-7xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-truck text-green-600"></i>
        Laporan Pengiriman Barang
    </h1>

    {{-- Form Filter --}}
    <form method="GET" class="mb-6 p-4 bg-gray-50 border rounded">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="text-sm font-semibold">Dari Tanggal:</label>
                <input type="date" name="from" value="{{ request('from') }}"
                    class="w-full border rounded p-2">
            </div>

            <div>
                <label class="text-sm font-semibold">Sampai Tanggal:</label>
                <input type="date" name="to" value="{{ request('to') }}"
                    class="w-full border rounded p-2">
            </div>

        </div>

        <div class="mt-4 flex gap-3">
            <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Filter
            </button>

            <a href="{{ route('admin.laporan.pengiriman.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Reset
            </a>
        </div>
    </form>

    <div class="mb-4">
        <a href="{{ route('admin.laporan.pengiriman-pdf', request()->all()) }}"
           class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>


    {{-- Tabel Laporan --}}
    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">ID Pesanan</th>
            <th class="border p-2">Customer</th>
            <th class="border p-2">Total</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Tanggal Dikirim</th>
            <th class="border p-2">Tanggal Selesai</th>
        </tr>
        </thead>

        <tbody>
        @forelse($orders as $order)
            <tr class="hover:bg-gray-50">
                <td class="border p-2">#{{ $order->id }}</td>
                <td class="border p-2">{{ $order->user->nama }}</td>
                <td class="border p-2">Rp {{ number_format($order->total,0,',','.') }}</td>

                <td class="border p-2 text-center">
                    @if($order->status == 'diproses')
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Diproses</span>
                    @elseif($order->status == 'dikirim')
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Dikirim</span>
                    @else
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Selesai</span>
                    @endif
                </td>

                <td class="border p-2">
                    {{ $order->status == 'dikirim' || $order->status == 'selesai' ? $order->updated_at->format('d M Y H:i') : '-' }}
                </td>

                <td class="border p-2">
                    {{ $order->status == 'selesai' ? $order->updated_at->format('d M Y H:i') : '-' }}
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="6" class="text-center p-3 text-gray-500">
                    Tidak ada data pengiriman.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>
@endsection
