@extends('layouts.customer')
@section('title', 'Keranjang Saya')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded shadow">

    <h1 class="text-2xl font-semibold mb-4">Keranjang Saya</h1>

    {{-- Notifikasi sukses / error --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 mb-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    {{-- ⏱️ Countdown waktu keranjang --}}
    @if(isset($remainingSeconds) && $remainingSeconds > 0)
        <div id="cart-timer"
             class="mb-4 p-3 rounded bg-yellow-50 border border-yellow-200 text-sm text-yellow-800">
            <strong>Perhatian:</strong>
            Keranjang ini akan kedaluwarsa dalam
            <span id="timer-text" class="font-semibold"></span>.
            Jika tidak di-checkout, keranjang akan dihapus otomatis.
        </div>
    @endif

    @if($carts->count() > 0)
        @php $grandTotal = 0; @endphp

        <div class="overflow-x-auto">
            <table class="w-full border text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border text-left">Produk</th>
                        <th class="p-2 border text-center">Asal</th>
                        <th class="p-2 border text-center">Harga</th>
                        <th class="p-2 border text-center">Jumlah</th>
                        <th class="p-2 border text-center">Subtotal</th>
                        <th class="p-2 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carts as $item)
                        @php
                            $product = $item->product_type === 'supplier'
                                ? $item->productSupplier
                                : $item->productAdmin;

                            $isPromoActive = $item->product_type === 'admin'
                                && $product
                                && $product->promo
                                && $product->promo->is_active;

                            if ($item->product_type === 'supplier') {
                                $harga = $product->harga_jual ?? $product->harga_awal ?? 0;
                            } else {
                                $harga = $isPromoActive
                                    ? $product->promo->harga_promo
                                    : ($product->harga ?? 0);
                            }

                            $subtotal = $harga * $item->quantity;
                            $grandTotal += $subtotal;
                        @endphp

                        @if($product)
                            <tr>
                                <td class="p-2 border">
                                    <div class="flex items-center gap-3">
                                        @if($product->gambar)
                                            <img src="{{ asset('storage/' . $product->gambar) }}"
                                                 class="h-12 w-12 object-cover rounded">
                                        @else
                                            <div class="h-12 w-12 bg-gray-100 flex items-center justify-center text-gray-400">?</div>
                                        @endif
                                        <span class="font-medium text-gray-800">{{ $product->nama }}</span>
                                    </div>
                                </td>

                                <td class="p-2 border text-center capitalize">
                                    {{ $item->product_type }}
                                </td>

                                <td class="p-2 border text-center">
                                    @if($item->product_type === 'admin' && $isPromoActive)
                                        <div>
                                            <p class="text-green-600 font-semibold">
                                                Rp{{ number_format($product->promo->harga_promo, 0, ',', '.') }}
                                            </p>
                                            <p class="text-gray-400 line-through text-xs">
                                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                                            </p>
                                            <span class="text-yellow-600 text-xs font-medium">
                                                Promo
                                            </span>
                                        </div>
                                    @else
                                        <p class="font-semibold text-gray-800">
                                            Rp{{ number_format($harga, 0, ',', '.') }}
                                        </p>
                                    @endif
                                </td>

                                {{-- Form UPDATE qty: form sendiri, tidak bersarang --}}
                                <td class="p-2 border text-center">
                                    <form action="{{ route('customer.cart.update', $item->id) }}"
                                          method="POST"
                                          class="flex items-center justify-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                               class="w-14 border rounded text-center">
                                        <button class="bg-blue-500 text-white text-xs px-2 py-1 rounded hover:bg-blue-600">
                                            Ubah
                                        </button>
                                    </form>
                                </td>

                                <td class="p-2 border text-center font-semibold">
                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                </td>

                                {{-- Form HAPUS: juga form sendiri --}}
                                <td class="p-2 border text-center">
                                    <form action="{{ route('customer.cart.remove', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- TOTAL & TOMBOL CHECKOUT --}}
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 mt-6 border-t pt-4">
            <p class="text-lg font-semibold text-center sm:text-left">
                Total:
                <span class="text-green-700">
                    Rp{{ number_format($grandTotal, 0, ',', '.') }}
                </span>
            </p>

            @if($grandTotal > 0)
                <form action="{{ route('customer.checkout.prepare') }}" method="POST">
                    @csrf
                    @foreach($carts as $item)
                        <input type="hidden" name="cart_ids[]" value="{{ $item->id }}">
                    @endforeach
                    <button type="submit"
                        class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 transition">
                        <i class="fa fa-credit-card mr-1"></i> Lanjutkan ke Checkout
                    </button>
                </form>
            @else
                <button disabled
                    class="bg-gray-300 text-gray-600 px-5 py-2 rounded cursor-not-allowed">
                    Keranjang Kosong
                </button>
            @endif
        </div>
    @else
        <p class="text-center text-gray-500 py-10">Keranjang Anda kosong.</p>
    @endif
</div>

{{-- SCRIPT COUNTDOWN --}}
@if(isset($remainingSeconds) && $remainingSeconds > 0)
<script>
    (function() {
        let remaining = {{ $remainingSeconds }}; // detik dari server
        const timerText = document.getElementById('timer-text');
        const timerBox  = document.getElementById('cart-timer');

        function updateTimer() {
            if (!timerText) return;

            if (remaining <= 0) {
                timerText.textContent = '00:00';
                if (timerBox) {
                    timerBox.textContent = 'Keranjang Anda telah kedaluwarsa. Halaman akan dimuat ulang...';
                }
                // reload, backend akan menghapus keranjang
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
                return;
            }

            const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
            const seconds = String(remaining % 60).padStart(2, '0');
            timerText.textContent = `${minutes}:${seconds}`;
            remaining--;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    })();
</script>
@endif

@endsection
