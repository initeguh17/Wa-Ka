@extends('layouts.customer')
@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-semibold mb-4">Detail Pesanan</h1>

    {{-- Info Umum --}}
    <div class="mb-6 space-y-1">
        <p><b>Tanggal:</b> {{ $order->created_at->translatedFormat('d M Y H:i') }}</p>
        <p><b>Metode Pembayaran:</b> {{ ucfirst($order->metode_bayar) }}</p>
        <p><b>Status:</b> {{ ucfirst($order->status) }}</p>

        {{-- Nama Kurir --}}
        @php
            $kurir = \App\Models\User::where('role', 'delivery')->first();
        @endphp
        @if(in_array($order->status, ['dikirim', 'selesai']))
            <p><b>Kurir Pengantar:</b> {{ $kurir->nama ?? 'Tidak diketahui' }}</p>
        @else
            <p><b>Kurir Pengantar:</b> <span class="text-gray-500 italic">Belum ditugaskan</span></p>
        @endif
    </div>

    {{-- Daftar Item --}}
    <div class="overflow-x-auto mb-6">
        <table class="w-full text-sm border">
            <thead class="bg-green-100">
                <tr>
                    <th class="p-2 border text-left">Produk</th>
                    <th class="p-2 border text-center">Jenis</th>
                    <th class="p-2 border text-center">Qty</th>
                    <th class="p-2 border text-right">Harga</th>
                    <th class="p-2 border text-right">Subtotal</th>
                    @if($order->status === 'selesai')
                        <th class="p-2 border text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($items as $item)
                    @php
                        $produk = $item->product_type === 'admin'
                            ? \App\Models\Product::find($item->product_id)
                            : \App\Models\SupplierProduct::find($item->product_id);

                        $isPromo = false;
                        $harga = 0;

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

                    <tr class="border-b">
                        <td class="p-2 border">
                            {{ $produk->nama ?? 'Produk tidak ditemukan' }}
                            @if($isPromo)
                                <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Promo</span>
                            @endif
                        </td>
                        <td class="p-2 border text-center capitalize">{{ $item->product_type }}</td>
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
                        <td class="p-2 border text-right font-semibold">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </td>

                        {{-- Tombol Ulasan Produk --}}
                        @if($order->status === 'selesai')
                        <td class="p-2 border text-center">
                            <a href="{{ route('customer.reviews.create', ['order' => $order->id, 'product_id' => $item->product_id, 'type' => $item->product_type]) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded">
                                📝 Beri Ulasan
                            </a>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Total Pembayaran --}}
    <div class="text-right mt-4">
        <p class="text-gray-600">Total Pembayaran:</p>
        <p class="text-2xl font-semibold text-green-700">
            Rp{{ number_format($total, 0, ',', '.') }}
        </p>
    </div>

    {{-- Tombol Ulasan Delivery --}}
    @if($order->status === 'selesai')
        <div class="mt-6 text-right">
            <a href="{{ route('customer.reviews.delivery', ['order' => $order->id]) }}"
            class="bg-gray-500 hover:bg-gray-600 text-black px-4 py-2 rounded">
                🚚 Beri Ulasan Delivery
            </a>
        </div>
    @endif


    {{-- Tombol Kembali --}}
    <div class="mt-6">
        <a href="{{ route('customer.orders.index') }}" class="text-gray-600 hover:text-gray-800">
            ← Kembali ke Daftar Pesanan
        </a>
    </div>
</div>
@endsection
