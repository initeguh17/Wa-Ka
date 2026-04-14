@extends('layouts.delivery')
@section('title', 'Dashboard Delivery')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-emerald-800 flex items-center gap-2">
            <i class="fa-solid fa-truck"></i> Dashboard Delivery
        </h1>
        <p class="text-sm text-gray-500">
            Selamat datang, <span class="font-medium text-gray-800">{{ Auth::user()->nama ?? 'Kurir' }}</span> 👋
        </p>
    </div>

    {{-- Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-emerald-700 text-white rounded-xl p-4 shadow hover:shadow-lg transition">
            <p class="text-sm text-emerald-100">Total Pesanan</p>
            <h2 class="text-2xl font-bold mt-1">{{ $totalOrders }}</h2>
        </div>

        <div class="bg-yellow-500 text-white rounded-xl p-4 shadow hover:shadow-lg transition">
            <p class="text-sm text-yellow-100">Sedang Dikirim</p>
            <h2 class="text-2xl font-bold mt-1">{{ $inProgress }}</h2>
        </div>

        <div class="bg-green-600 text-white rounded-xl p-4 shadow hover:shadow-lg transition">
            <p class="text-sm text-green-100">Selesai</p>
            <h2 class="text-2xl font-bold mt-1">{{ $completedOrders }}</h2>
        </div>

        <div class="bg-rose-600 text-white rounded-xl p-4 shadow hover:shadow-lg transition">
            <p class="text-sm text-rose-100">Dibatalkan</p>
            <h2 class="text-2xl font-bold mt-1">{{ $cancelledOrders }}</h2>
        </div>
    </div>

    {{-- Daftar Kurir --}}
    <div class="bg-white rounded-xl shadow p-5">
        <h2 class="text-lg font-semibold text-emerald-800 mb-3 flex items-center gap-2">
            <i class="fa-solid fa-users"></i> Daftar Kurir Aktif
        </h2>

        @if($deliveryUsers->isEmpty())
            <p class="text-gray-500 text-sm py-6 text-center">Belum ada data kurir.</p>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($deliveryUsers as $kurir)
                    <div class="p-4 border rounded-lg bg-gray-50 hover:shadow-sm transition">
                        <div class="flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($kurir->nama) }}&background=0B4F2B&color=fff"
                                 class="h-10 w-10 rounded-full border border-emerald-100 object-cover">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $kurir->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $kurir->email }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Daftar Pesanan Terbaru --}}
    <div class="bg-white rounded-xl shadow p-5">
        <h2 class="text-lg font-semibold text-emerald-800 flex items-center gap-2 mb-4">
            <i class="fa-solid fa-clock-rotate-left"></i> Pesanan Terbaru
        </h2>

        @if($recentOrders->isEmpty())
            <p class="text-gray-500 text-sm py-6 text-center">Belum ada pesanan yang tercatat.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border border-gray-100 rounded-lg">
                    <thead class="bg-emerald-700 text-white">
                        <tr>
                            <th class="py-2 px-3 text-left">#</th>
                            <th class="py-2 px-3 text-left">Customer</th>
                            <th class="py-2 px-3 text-left">Total</th>
                            <th class="py-2 px-3 text-left">Status</th>
                            <th class="py-2 px-3 text-left">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $i => $order)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="py-2 px-3">{{ $i + 1 }}</td>
                                <td class="py-2 px-3">{{ $order->user->name ?? 'Customer' }}</td>
                                <td class="py-2 px-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="py-2 px-3">
                                    @php
                                        $color = match($order->status) {
                                            'menunggu' => 'bg-gray-200 text-gray-800',
                                            'diproses' => 'bg-blue-200 text-blue-800',
                                            'dikirim' => 'bg-yellow-200 text-yellow-800',
                                            'selesai' => 'bg-green-200 text-green-800',
                                            'dibatalkan' => 'bg-rose-200 text-rose-800',
                                            default => 'bg-gray-100 text-gray-600'
                                        };
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $color }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="py-2 px-3">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
