@extends('layouts.customer')
@section('title', 'Dashboard Customer')

@section('content')
<div class="max-w-6xl mx-auto p-6 space-y-8">

    {{-- ===================== MENU PRODUK PILIHAN ===================== --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <i class="fa fa-utensils text-green-600"></i> Menu Produk Pilihan
            </h2>
            <a href="{{ route('customer.products.index') }}" class="text-green-600 text-sm font-medium hover:underline">
                Lihat Semua
            </a>
        </div>

        {{-- Produk Promo --}}
        @php
            $promoProducts = $adminProducts->filter(fn($p) => $p->promo && $p->promo->is_active);
            $normalProducts = $adminProducts->filter(fn($p) => !$p->promo || !$p->promo->is_active);
        @endphp

        @if($promoProducts->count() > 0)
        <h3 class="text-sm font-semibold text-yellow-600 mb-2 flex items-center gap-1">
            <i class="fa fa-star"></i> Promo Spesial
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-6">
            @foreach($promoProducts as $p)
                <a href="{{ route('customer.products.show', $p->slug) }}"
                    class="border rounded-lg overflow-hidden shadow hover:shadow-md transition bg-white relative">
                    <span class="absolute top-2 left-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded">Promo</span>
                    @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}" class="w-full h-32 object-cover">
                    @else
                        <div class="h-32 flex items-center justify-center bg-gray-100 text-gray-500 text-sm">No Image</div>
                    @endif
                    <div class="p-3">
                        <p class="font-semibold text-gray-800 line-clamp-1">{{ $p->nama }}</p>
                        <p class="text-green-600 font-bold text-sm">
                            Rp{{ number_format($p->promo->harga_promo, 0, ',', '.') }}
                            <span class="text-gray-400 line-through text-xs">
                                Rp{{ number_format($p->harga, 0, ',', '.') }}
                            </span>
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
        @endif

        {{-- Produk Admin --}}
        <h3 class="text-sm font-semibold text-green-700 mb-2 flex items-center gap-1">
            <i class="fa fa-store"></i> Produk Warung Kaum
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-6">
            @forelse($normalProducts as $p)
                <a href="{{ route('customer.products.show', $p->slug) }}"
                    class="border rounded-lg overflow-hidden shadow hover:shadow-md transition bg-white">
                    @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}" class="w-full h-32 object-cover">
                    @else
                        <div class="h-32 flex items-center justify-center bg-gray-100 text-gray-500 text-sm">No Image</div>
                    @endif
                    <div class="p-3">
                        <p class="font-semibold text-gray-800 line-clamp-1">{{ $p->nama }}</p>
                        <p class="text-green-600 font-bold text-sm">Rp{{ number_format($p->harga, 0, ',', '.') }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-gray-500">Tidak ada produk admin.</p>
            @endforelse
        </div>

        {{-- Produk Supplier --}}
        <h3 class="text-sm font-semibold text-blue-700 mb-2 flex items-center gap-1">
            <i class="fa fa-truck"></i> Produk Supplier
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @forelse($supplierProducts as $p)
                <a href="{{ route('customer.products.show', $p->slug) }}"
                    class="border rounded-lg overflow-hidden shadow hover:shadow-md transition bg-white relative">
                    <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded">Supplier</span>
                    @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}" class="w-full h-32 object-cover">
                    @else
                        <div class="h-32 flex items-center justify-center bg-gray-100 text-gray-500 text-sm">No Image</div>
                    @endif
                    <div class="p-3">
                        <p class="font-semibold text-gray-800 line-clamp-1">{{ $p->nama }}</p>
                        {{-- <p class="text-green-600 font-bold">Rp{{ number_format($p->harga, 0, ',', '.') }}</p> --}}
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-gray-500">Tidak ada produk supplier.</p>
            @endforelse
        </div>
    </div>
</div>

<style>
.trans { transition: all .2s ease; }
.hover-lift:hover { transform: translateY(-2px); }
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
