@extends('layouts.delivery')
@section('title', 'Laporan Pengiriman')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-6">Laporan Pengiriman</h1>

    {{-- Filter Tanggal --}}
    <form method="GET" action="{{ route('delivery.report.index') }}" class="flex flex-wrap items-end gap-3 mb-6">
        <div>
            <label for="start_date" class="block text-sm font-medium">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" value="{{ $start }}" class="border rounded p-2">
        </div>
        <div>
            <label for="end_date" class="block text-sm font-medium">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" value="{{ $end }}" class="border rounded p-2">
        </div>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Filter
        </button>

        @if($orders->count())
        <a href="{{ route('delivery.report.exportPdf', ['start_date' => $start, 'end_date' => $end]) }}"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            📄 Export PDF
        </a>
        @endif
    </form>

    {{-- Tabel Data --}}
    @if($orders->count())
        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Pelanggan</th>
                    <th class="p-2 border">Total</th>
                    <th class="p-2 border">Waktu Kirim</th>
                    <th class="p-2 border">Waktu Selesai</th>
                    <th class="p-2 border">Durasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @php
                        $durasi = $order->created_at->diffInMinutes($order->updated_at);
                    @endphp
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                        <td class="p-2 border">{{ $order->user->nama }}</td>
                        <td class="p-2 border text-right">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-2 border">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="p-2 border">{{ $order->updated_at->format('d M Y H:i') }}</td>
                        <td class="p-2 border text-center">{{ $durasi }} menit</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500 text-center py-10">Belum ada data pengiriman selesai.</p>
    @endif
</div>
@endsection
