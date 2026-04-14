@extends('layouts.customer')
@section('title', 'Belanja Produk')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- Header, Search, dan Filter Kategori --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-3">
        <h1 class="text-2xl font-semibold">Menu Produk</h1>

        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            {{-- Form Search --}}
            <form method="GET" action="{{ route('customer.products.index') }}" class="flex gap-2 w-full sm:w-auto">
                <input type="text" name="search" placeholder="Cari produk..."
                    value="{{ request('search') }}"
                    class="w-full sm:w-64 border rounded p-2 focus:ring-2 focus:ring-green-500 outline-none">
                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    <i class="fa fa-search"></i>
                </button>
            </form>

            {{-- Filter Kategori --}}
            <form method="GET" action="{{ route('customer.products.index') }}" class="flex gap-2">
                <select name="kategori" class="border rounded p-2 focus:ring-2 focus:ring-green-500 outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $kategori)
                        <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                            {{ ucfirst($kategori) }}
                        </option>
                    @endforeach
                </select>
                <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">
                    <i class="fa fa-filter"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- ===================== PEMISAHAN PRODUK ===================== --}}
    @php
        $promoProducts = $products->filter(fn($p) => $p->tipe !== 'supplier' && $p->promo && $p->promo->is_active);
        $adminProducts = $products->filter(fn($p) => $p->tipe !== 'supplier' && (!$p->promo || !$p->promo->is_active));
        $supplierProducts = $products->filter(fn($p) => $p->tipe === 'supplier');
    @endphp

    {{-- ===================== PRODUK PROMO ===================== --}}
    @if($promoProducts->count() > 0)
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-4 text-yellow-600 flex items-center gap-2">
            <i class="fa fa-star"></i> Promo Spesial Hari Ini
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($promoProducts as $p)
                @php
                    $isSupplier = $p->tipe === 'supplier';
                    $promo = !$isSupplier ? $p->promo : null;
                    $isPromoActive = $promo && $promo->is_active;
                @endphp

                <a href="{{ $isSupplier
                            ? route('customer.products.show', 'supplier-' . $p->id)
                            : route('customer.products.show', $p->slug) }}"
                    class="bg-white rounded-lg shadow hover-lift transition overflow-hidden relative block">

                    {{-- Badge Promo --}}
                    @if($isPromoActive)
                        <span class="absolute top-2 left-2 bg-yellow-500 text-white text-xs font-semibold px-2 py-1 rounded">
                            Promo Hari Ini
                        </span>
                    @endif

                    {{-- Gambar --}}
                    @if($p->gambar)
                        <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" class="w-full h-40 object-cover">
                    @else
                        <div class="h-40 flex items-center justify-center bg-gray-100 text-gray-500">No Image</div>
                    @endif

                    {{-- Detail --}}
                    <div class="p-3 space-y-1">
                        <h3 class="font-semibold text-gray-800 line-clamp-1 hover:text-green-600">{{ $p->nama }}</h3>
                        <p class="text-sm text-gray-500">{{ $p->kategori ?? '-' }}</p>

                        <div class="flex items-center gap-2">
                            <p class="text-green-600 font-bold">
                                Rp{{ number_format($promo->harga_promo, 0, ',', '.') }}
                            </p>
                            <p class="text-gray-400 line-through text-sm">
                                Rp{{ number_format($p->harga, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ===================== PRODUK ASLI (ADMIN) ===================== --}}
    @if($adminProducts->count() > 0)
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-4 text-green-700 flex items-center gap-2">
            <i class="fa fa-store"></i> Produk Warung Kaum
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($adminProducts as $p)
                @php
                    $isSupplier = $p->tipe === 'supplier';
                    $promo = !$isSupplier ? $p->promo : null;
                    $isPromoActive = $promo && $promo->is_active;
                @endphp

                <a href="{{ $isSupplier
                            ? route('customer.products.show', 'supplier-' . $p->id)
                            : route('customer.products.show', $p->slug) }}"
                    class="bg-white rounded-lg shadow hover-lift transition overflow-hidden relative block">

                    {{-- Gambar --}}
                    @if($p->gambar)
                        <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" class="w-full h-40 object-cover">
                    @else
                        <div class="h-40 flex items-center justify-center bg-gray-100 text-gray-500">No Image</div>
                    @endif

                    {{-- Detail --}}
                    <div class="p-3 space-y-1">
                        <h3 class="font-semibold text-gray-800 line-clamp-1 hover:text-green-600">{{ $p->nama }}</h3>
                        <p class="text-sm text-gray-500">{{ $p->kategori ?? '-' }}</p>
                        <p class="text-green-600 font-bold">Rp{{ number_format($p->harga, 0, ',', '.') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ===================== PRODUK SUPPLIER ===================== --}}
    @if($supplierProducts->count() > 0)
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-4 text-blue-700 flex items-center gap-2">
            <i class="fa fa-truck"></i> Produk Supplier
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($supplierProducts as $p)
                @php
                    $isSupplier = $p->tipe === 'supplier';
                    $promo = !$isSupplier ? $p->promo : null;
                    $isPromoActive = $promo && $promo->is_active;
                @endphp

                <a href="{{ $isSupplier
                            ? route('customer.products.show', 'supplier-' . $p->id)
                            : route('customer.products.show', $p->slug) }}"
                    class="bg-white rounded-lg shadow hover-lift transition overflow-hidden relative block">

                    {{-- Badge Supplier --}}
                    <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs font-semibold px-2 py-1 rounded">
                        Supplier
                    </span>

                    {{-- Gambar --}}
                    @if($p->gambar)
                        <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" class="w-full h-40 object-cover">
                    @else
                        <div class="h-40 flex items-center justify-center bg-gray-100 text-gray-500">No Image</div>
                    @endif

                    {{-- Detail --}}
                    <div class="p-3 space-y-1">
                        <h3 class="font-semibold text-gray-800 line-clamp-1 hover:text-green-600">{{ $p->nama }}</h3>
                        <p class="text-sm text-gray-500">{{ $p->kategori ?? '-' }}</p>
                        <p class="text-green-600 font-bold">Rp{{ number_format($p->harga, 0, ',', '.') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Jika Semua Kosong --}}
    @if($promoProducts->isEmpty() && $adminProducts->isEmpty() && $supplierProducts->isEmpty())
        <p class="col-span-full text-center text-gray-500 py-10">Tidak ada produk ditemukan.</p>
    @endif

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection
