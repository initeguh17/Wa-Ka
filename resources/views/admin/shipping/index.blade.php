@extends('layouts.admin')
@section('title', 'Pengiriman Pesanan')

@section('content')
<div class="p-6 bg-white rounded shadow max-w-7xl mx-auto">

    <h1 class="text-2xl font-semibold mb-4 flex items-center gap-2">
        <i class="fa fa-truck-fast text-green-600"></i>
        Pengiriman Pesanan
    </h1>

    <p class="text-gray-600 mb-4">Memantau pesanan yang sudah dikemas, sedang dikirim, dan sudah diterima.</p>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">ID</th>
            <th class="border p-2">Customer</th>
            <th class="border p-2">Total</th>
            <th class="border p-2">Metode Bayar</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Tanggal</th>
        </tr>
        </thead>

        <tbody>
        @foreach($orders as $order)
            <tr class="hover:bg-gray-50">
                <td class="border p-2">{{ $order->id }}</td>
                <td class="border p-2">{{ $order->user->nama }}</td>
                <td class="border p-2">Rp {{ number_format($order->total,0,',','.') }}</td>
                <td class="border p-2 capitalize">{{ $order->metode_bayar }}</td>

                <td class="border p-2 text-center">
                    @if($order->status == 'diproses')
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                            Diproses
                        </span>
                    @elseif($order->status == 'dikirim')
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                            Dalam Pengiriman
                        </span>
                    @else
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                            Selesai
                        </span>
                    @endif
                </td>

                <td class="border p-2 text-gray-500">
                    {{ $order->created_at->format('d M Y') }}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    @if($orders->count() === 0)
        <p class="mt-4 text-center text-gray-500">Tidak ada data pengiriman.</p>
    @endif

</div>
@endsection
