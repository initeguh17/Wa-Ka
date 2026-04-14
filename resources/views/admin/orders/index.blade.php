@extends('layouts.admin')
@section('title', 'Kelola Pesanan')

@section('content')
<div class="max-w-7xl mx-auto p-6 bg-white rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-6">Kelola Pesanan</h1>

    @if(session('success'))
        <div class="mb-4 text-green-600 font-medium">{{ session('success') }}</div>
    @endif

    <table class="w-full text-sm border-collapse">
        <thead class="bg-gray-100 border-b">
            <tr class="text-left">
                <th class="p-3">#</th>
                <th class="p-3">Pelanggan</th>
                <th class="p-3">Total Normal</th>
                <th class="p-3">Total Setelah Diskon</th>
                <th class="p-3">Status</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                @php
                    $totalNormal = 0;
                    $totalDiskon = 0;
                    $adaPromo = false;

                    foreach ($order->items as $item) {
                        // Produk dari admin
                        if ($item->product_type === 'admin') {
                            $produk = \App\Models\Product::find($item->product_id);
                            if ($produk) {
                                $hargaNormal = $produk->harga_jual ?? $item->harga ?? 0;
                                $promo = \App\Models\Promo::where('product_id', $produk->id)
                                    ->where('tanggal_mulai', '<=', now())
                                    ->where('tanggal_selesai', '>=', now())
                                    ->first();
                                if ($promo) {
                                    $hargaDiskon = $promo->harga_promo;
                                    $adaPromo = true;
                                } else {
                                    $hargaDiskon = $hargaNormal;
                                }
                            } else {
                                $hargaNormal = $hargaDiskon = $item->harga ?? 0;
                            }
                        }
                        // Produk dari supplier
                        else {
                            $produk = \App\Models\SupplierProduct::find($item->product_id);
                            $hargaNormal = $produk->harga_awal ?? $item->harga ?? 0;
                            $hargaDiskon = $hargaNormal;
                        }

                        $totalNormal += $hargaNormal * $item->quantity;
                        $totalDiskon += $hargaDiskon * $item->quantity;
                    }
                @endphp

                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $order->user->nama ?? 'Tidak diketahui' }}</td>

                    {{-- Total Normal --}}
                    <td class="p-3 text-gray-600 font-medium">
                        Rp{{ number_format($totalNormal, 0, ',', '.') }}
                    </td>

                    {{-- Total Diskon --}}
                    <td class="p-3 font-semibold">
                        @if($adaPromo && $totalDiskon < $totalNormal)
                            <span class="text-red-600">
                                Rp{{ number_format($totalDiskon, 0, ',', '.') }}
                            </span>
                            <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Promo</span>
                        @else
                            <span class="text-green-700">
                                Rp{{ number_format($totalDiskon, 0, ',', '.') }}
                            </span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-white text-xs
                            @if($order->status == 'menunggu') bg-yellow-500
                            @elseif($order->status == 'diproses') bg-blue-500
                            @elseif($order->status == 'dikirim') bg-indigo-500
                            @elseif($order->status == 'selesai') bg-green-600
                            @else bg-red-500 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>

                    {{-- Tanggal --}}
                    <td class="p-3">{{ $order->created_at->format('d M Y') }}</td>

                    {{-- Aksi --}}
                    <td class="p-3 text-center">
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           class="text-blue-600 hover:underline">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
