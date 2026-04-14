@extends('layouts.delivery')
@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-semibold mb-6">Detail Pesanan</h1>

    {{-- Informasi Umum --}}
    <div class="mb-4 space-y-1">
        <p><strong>Pelanggan:</strong> {{ $order->user->nama }}</p>
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
        <p><strong>Status:</strong>
            <span class="px-2 py-1 rounded text-xs font-medium
                {{ $order->status === 'selesai' ? 'bg-green-100 text-green-700' :
                   ($order->status === 'dikirim' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700') }}">
                {{ ucfirst($order->status) }}
            </span>
        </p>
    </div>

    {{-- Daftar Produk --}}
    <table class="w-full text-sm border mt-4">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Produk</th>
                <th class="p-2 border text-center">Qty</th>
                <th class="p-2 border text-right">Harga</th>
                <th class="p-2 border text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($order->items as $item)
                @php
                    $produk = $item->productAdmin ?? $item->productSupplier;
                    $isPromo = false;
                    $harga = $item->harga ?? 0;

                    // Cek promo jika produk admin
                    if ($item->product_type === 'admin' && $produk) {
                        $promo = \App\Models\Promo::where('product_id', $produk->id)
                            ->where('tanggal_mulai', '<=', now())
                            ->where('tanggal_selesai', '>=', now())
                            ->first();
                        if ($promo) {
                            $isPromo = true;
                            $harga = $promo->harga_promo;
                        } else {
                            $harga = $produk->harga_jual ?? $item->harga ?? 0;
                        }
                    } elseif ($item->product_type === 'supplier' && $produk) {
                        $harga = $produk->harga_awal ?? $item->harga ?? 0;
                    }

                    $subtotal = $harga * $item->quantity;
                    $total += $subtotal;
                @endphp

                <tr>
                    <td class="p-2 border">
                        {{ $produk->nama ?? 'Produk tidak ditemukan' }}
                        @if($isPromo)
                            <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Promo</span>
                        @endif
                    </td>
                    <td class="p-2 border text-center">{{ $item->quantity }}</td>
                    <td class="p-2 border text-right">
                        @if($isPromo && isset($produk->harga_jual))
                            <span class="text-gray-400 line-through mr-1">
                                Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}
                            </span>
                        @endif
                        <span class="{{ $isPromo ? 'text-red-600 font-semibold' : '' }}">
                            Rp{{ number_format($harga, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="p-2 border text-right">
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Total --}}
    <div class="text-right mt-4">
        <p class="font-semibold text-lg text-green-700">
            Total: Rp{{ number_format($total, 0, ',', '.') }}
        </p>
    </div>

    {{-- Tombol Tandai Selesai (hanya jika belum selesai) --}}
    @if($order->status !== 'selesai')
        <form action="{{ route('delivery.orders.done', $order->id) }}" method="POST" class="mt-6 text-right">
            @csrf
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                ✅ Tandai Selesai
            </button>
        </form>
    @endif
</div>
@endsection
