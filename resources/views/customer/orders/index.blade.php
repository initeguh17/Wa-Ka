@extends('layouts.customer')
@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-semibold mb-4">Pesanan Saya</h1>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 mb-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    {{-- Tabel Pesanan --}}
    @if($orders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-green-100">
                    <tr>
                        <th class="p-2 border">#</th>
                        <th class="p-2 border">Tanggal</th>
                        <th class="p-2 border text-right">Total (Promo)</th>
                        <th class="p-2 border">Metode</th>
                        <th class="p-2 border">Status</th>
                        <th class="p-2 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        @php
                            $totalNormal = 0;
                            $totalPromo = 0;
                            $adaPromo = false;

                            foreach ($order->items as $item) {
                                $produk = $item->productAdmin ?? $item->productSupplier;
                                $hargaNormal = $produk->harga_jual ?? $produk->harga_awal ?? $item->harga ?? 0;
                                $hargaAkhir = $hargaNormal;

                                // Cek apakah produk admin punya promo aktif
                                if ($item->product_type === 'admin' && $produk) {
                                    $promo = \App\Models\Promo::where('product_id', $produk->id)
                                        ->where('tanggal_mulai', '<=', now())
                                        ->where('tanggal_selesai', '>=', now())
                                        ->first();

                                    if ($promo) {
                                        $hargaAkhir = $promo->harga_promo;
                                        $adaPromo = true;
                                    }
                                }

                                $totalNormal += $hargaNormal * $item->quantity;
                                $totalPromo += $hargaAkhir * $item->quantity;
                            }

                            $selisih = $totalNormal - $totalPromo;
                        @endphp

                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                            <td class="p-2 border text-center">
                                {{ $order->created_at->translatedFormat('d M Y H:i') }}
                            </td>
                            <td class="p-2 border text-right">
                                @if($adaPromo && $selisih > 0)
                                    <span class="block text-gray-400 line-through">
                                        Rp{{ number_format($totalNormal, 0, ',', '.') }}
                                    </span>
                                    <span class="text-red-600 font-semibold">
                                        Rp{{ number_format($totalPromo, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-green-600 ml-1">
                                        (Hemat Rp{{ number_format($selisih, 0, ',', '.') }})
                                    </span>
                                @else
                                    <span class="text-green-700 font-semibold">
                                        Rp{{ number_format($totalNormal, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>
                            <td class="p-2 border text-center">{{ ucfirst($order->metode_bayar) }}</td>
                            <td class="p-2 border text-center">
                                @php
                                    $statusColor = match($order->status) {
                                        'menunggu' => 'bg-yellow-100 text-yellow-700',
                                        'diproses' => 'bg-blue-100 text-blue-700',
                                        'dikirim' => 'bg-purple-100 text-purple-700',
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'dibatalkan' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded text-xs font-medium {{ $statusColor }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="p-2 border text-center">
                                <a href="{{ route('customer.orders.show', $order->id) }}"
                                   class="text-green-600 hover:text-green-800 font-medium">
                                    Lihat Detail →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <p class="text-center text-gray-500 py-10">Belum ada pesanan.</p>
    @endif
</div>
@endsection
