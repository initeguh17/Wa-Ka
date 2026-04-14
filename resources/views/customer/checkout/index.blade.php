@extends('layouts.customer')
@section('title', 'Checkout Pesanan')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded-lg shadow">

    {{-- Step bar --}}
    <div class="flex items-center justify-center mb-6 text-sm font-medium">
        <div class="flex items-center gap-2 text-green-700">
            <i class="fa fa-shopping-cart"></i> Keranjang
        </div>
        <div class="mx-3 text-gray-400">→</div>
        <div class="flex items-center gap-2 text-green-700 font-semibold">
            <i class="fa fa-credit-card"></i> Checkout
        </div>
    </div>

    {{-- Judul --}}
    <h1 class="text-xl font-semibold mb-4 flex items-center gap-2">
        <i class="fa fa-credit-card text-green-600"></i> Checkout Pesanan
    </h1>

    {{-- Notifikasi sukses / error --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 mb-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    {{-- DAFTAR PRODUK --}}
    <div class="overflow-x-auto mb-6">
        <table class="w-full text-sm border">
            <thead class="bg-green-100">
                <tr>
                    <th class="px-3 py-2 border">Produk</th>
                    <th class="px-3 py-2 border">Jenis</th>
                    <th class="px-3 py-2 border text-center">Qty</th>
                    <th class="px-3 py-2 border text-right">Harga</th>
                    <th class="px-3 py-2 border text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cartItems as $item)
                    <tr class="border-b">
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-2">
                                {{ $item->product->nama }}
                                @if($item->is_promo)
                                    <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded">Promo</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-3 py-2 capitalize">{{ $item->product_type }}</td>
                        <td class="px-3 py-2 text-center">{{ $item->quantity }}</td>
                        <td class="px-3 py-2 text-right">
                            @if($item->is_promo)
                                <span class="text-green-700 font-semibold">
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </span><br>
                                <span class="text-xs line-through text-gray-500">
                                    Rp{{ number_format($item->product->harga, 0, ',', '.') }}
                                </span>
                            @else
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            @endif
                        </td>
                        <td class="px-3 py-2 text-right font-semibold text-green-700">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-4">
                            Tidak ada produk dalam checkout.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- TOTAL --}}
    <div class="flex justify-end mb-6">
        <div class="text-right">
            <p class="text-gray-600">Total Pembayaran:</p>
            <p class="text-2xl font-semibold text-green-700">
                Rp{{ number_format($total, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- FORM CHECKOUT --}}
    <form id="checkoutForm" action="{{ route('customer.checkout.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium text-sm text-gray-700 mb-1">Alamat Pengiriman</label>
            <textarea name="alamat" rows="3"
                class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500"
                placeholder="Masukkan alamat lengkap Anda..." required></textarea>
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700 mb-1">Metode Pembayaran</label>
            <select name="metode_bayar"
                class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500" required>
                <option value="">-- Pilih Metode --</option>
                <option value="COD">Bayar di Tempat (COD)</option>
                <option value="Transfer">Transfer Bank / QRIS</option>
                <option value="Barcode">Barcode / E-Wallet (Dana, OVO, Gopay, ShopeePay)</option>
            </select>
        </div>

        {{-- Upload bukti bayar --}}
        <div id="bukti-bayar-field" class="hidden">
            <label class="block font-medium text-sm text-gray-700 mb-1">Upload Bukti Pembayaran</label>
            <input type="file" name="bukti_bayar" class="w-full border rounded p-2">
            <p class="text-xs text-gray-500 mt-1">
                *Hanya isi jika menggunakan Transfer atau Barcode / E-Wallet
            </p>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('customer.cart.index') }}"
               class="text-gray-600 hover:text-gray-800 border px-4 py-2 rounded">
                <i class="fa fa-arrow-left mr-1"></i> Kembali
            </a>

            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded shadow">
                <i class="fa fa-check mr-1"></i> Konfirmasi & Pesan
            </button>
        </div>
    </form>
</div>

{{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Script tambahan --}}
<script>
document.querySelector('[name="metode_bayar"]').addEventListener('change', function() {
    const field = document.getElementById('bukti-bayar-field');
    const metode = this.value;
    // Tampilkan input jika metode Transfer atau Barcode/Ewallet
    if (metode === 'Transfer' || metode === 'Barcode') {
        field.classList.remove('hidden');
    } else {
        field.classList.add('hidden');
    }
});

// 🔔 Popup SweetAlert sebelum konfirmasi pesanan
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Perhatian!',
        text: 'Layanan pengantaran hanya tersedia di daerah Banjarmasin. Apakah Anda tetap ingin melanjutkan pesanan?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, lanjutkan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Diproses...',
                text: 'Pesanan Anda sedang dikonfirmasi.',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500
            });
            setTimeout(() => this.submit(), 1500);
        } else {
            Swal.fire({
                title: 'Dibatalkan',
                text: 'Pesanan Anda dibatalkan.',
                icon: 'info',
                confirmButtonColor: '#6b7280'
            });
        }
    });
});
</script>
@endsection
