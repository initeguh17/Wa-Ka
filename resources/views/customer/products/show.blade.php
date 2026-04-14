@extends('layouts.customer')
@section('title', $product->nama)

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white p-6 rounded-lg shadow">

        {{-- Gambar Produk --}}
        <div>
            @if($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama }}"
                     class="w-full h-80 object-cover rounded-lg border">
            @else
                <div class="w-full h-80 flex items-center justify-center bg-gray-100 text-gray-500 rounded-lg">
                    Tidak ada gambar
                </div>
            @endif
        </div>

        {{-- Detail Produk --}}
        <div class="flex flex-col justify-between">
            <div>
                {{-- Nama dan Label --}}
                <h1 class="text-2xl font-semibold mb-1">{{ $product->nama }}</h1>
                <p class="text-gray-500 mb-3">{{ $product->kategori }}</p>

                {{-- Label Produk Supplier --}}
                @if($isSupplier)
                    <span class="inline-block mb-2 bg-blue-600 text-white text-xs px-3 py-1 rounded-full">
                        Produk Supplier
                    </span>
                @else
                    @php
                        $promo = $product->promo;
                        $isPromoActive = $promo && $promo->is_active;
                    @endphp
                    @if($isPromoActive)
                        <span class="inline-block mb-2 bg-yellow-500 text-white text-xs px-3 py-1 rounded-full">
                            Promo Hari Ini!
                        </span>
                    @endif
                @endif

                {{-- Harga --}}
                <div class="mb-4">
                    @if($isSupplier)
                        <p class="text-green-600 font-bold text-2xl">
                            Rp{{ number_format($product->harga_jual, 0, ',', '.') }}
                        </p>
                    @elseif($isPromoActive)
                        <div class="flex items-center gap-3">
                            <p class="text-green-600 font-bold text-2xl">
                                Rp{{ number_format($promo->harga_promo, 0, ',', '.') }}
                            </p>
                            <p class="text-gray-400 line-through text-lg">
                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="text-gray-600 text-sm">
                            Berlaku {{ optional($promo->tanggal_mulai)->format('d M') }} -
                            {{ optional($promo->tanggal_selesai)->format('d M Y') }}
                        </p>
                    @else
                        <p class="text-green-600 font-bold text-2xl">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    @endif
                </div>

                {{-- Deskripsi --}}
                <h3 class="font-semibold mb-1">Deskripsi Produk</h3>
                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $product->deskripsi }}
                </p>

                {{-- Info Supplier --}}
                @if($isSupplier && $product->supplier)
                    <div class="mt-5 p-4 bg-gray-50 border rounded-lg">
                        <p class="text-sm text-gray-500">Dipasarkan oleh:</p>
                        <p class="font-medium text-gray-800">
                            {{ $product->supplier->name }}
                        </p>
                        <p class="text-sm text-gray-600">{{ $product->supplier->email ?? '-' }}</p>
                    </div>
                @endif
            </div>

            {{-- Tombol Aksi --}}
            <div class="mt-6 flex items-center gap-3">
                <form method="POST" action="{{ route('customer.cart.add') }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="product_type" value="{{ $isSupplier ? 'supplier' : 'admin' }}">
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
                        <i class="fa fa-cart-plus mr-1"></i> Tambah ke Keranjang
                    </button>
                </form>

                <form method="POST" action="{{ route('customer.favorit.store') }}" onsubmit="return confirm('Tambahkan ke favorit?')">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="product_type" value="{{ $isSupplier ? 'supplier' : 'admin' }}">
                    <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                        <i class="fa fa-heart"></i>
                    </button>
                </form>

            </div>

        </div>
    </div>

    {{-- Rekomendasi Produk --}}
    <div class="mt-10">
        <h2 class="text-lg font-semibold mb-4">Produk Lainnya</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
            @foreach(\App\Models\Product::inRandomOrder()->take(4)->get() as $p)
                <a href="{{ route('customer.products.show', $p->slug) }}"
                   class="bg-white rounded-lg shadow hover-lift transition overflow-hidden">
                    @if($p->gambar)
                        <img src="{{ asset('storage/' . $p->gambar) }}" class="w-full h-36 object-cover">
                    @else
                        <div class="h-36 flex items-center justify-center bg-gray-100 text-gray-400">No Image</div>
                    @endif
                    <div class="p-3">
                        <h3 class="font-semibold text-gray-800 line-clamp-1">{{ $p->nama }}</h3>
                        <p class="text-green-600 font-bold text-sm">Rp{{ number_format($p->harga, 0, ',', '.') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
