@extends('layouts.customer')
@section('title', 'Informasi & Promo')

@section('content')
<div class="max-w-6xl mx-auto p-4">

    {{-- Judul Utama --}}
    <h1 class="text-xl font-semibold mb-5 flex items-center gap-2">
        <i class="fa fa-bullhorn text-green-600"></i> Informasi & Promo Terbaru
    </h1>

    {{-- === PROMO === --}}
    <section class="mb-8">
        <h2 class="text-lg font-semibold text-green-700 mb-3 flex items-center gap-2">
            <i class="fa fa-tags"></i> Promo Produk Aktif
        </h2>

        @if($promoProduk->isEmpty())
            <p class="text-gray-500 text-sm bg-white p-3 rounded shadow-sm text-center">
                Tidak ada promo aktif saat ini.
            </p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($promoProduk as $promo)
                    @php $product = $promo->product; @endphp
                    <div class="bg-white rounded-lg border hover:shadow-md transition p-3 flex items-start gap-3">
                        {{-- Gambar kecil --}}
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}"
                                 alt="{{ $product->nama }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 flex items-center justify-center bg-gray-100 rounded text-gray-400">
                                <i class="fa fa-image"></i>
                            </div>
                        @endif

                        {{-- Info --}}
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] bg-red-100 text-red-700 px-2 py-0.5 rounded">Promo</span>
                                <small class="text-gray-400 text-[11px]">{{ \Carbon\Carbon::parse($promo->tanggal_selesai)->translatedFormat('d M') }}</small>
                            </div>
                            <h3 class="text-sm font-semibold leading-tight mt-1">{{ $product->nama }}</h3>
                            <p class="text-xs text-gray-500 line-clamp-2">{{ $promo->judul ?? 'Promo Spesial!' }}</p>
                            <a href="{{ route('customer.products.show', $product->id) }}"
                               class="text-[11px] text-green-600 hover:underline mt-1 inline-block">
                               Lihat Produk →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- === PRODUK BARU ADMIN === --}}
    <section class="mb-8">
        <h2 class="text-lg font-semibold text-green-700 mb-3 flex items-center gap-2">
            <i class="fa fa-utensils"></i> Menu Baru Warung Kaum
        </h2>

        @if($produkBaru->isEmpty())
            <p class="text-gray-500 text-sm bg-white p-3 rounded shadow-sm text-center">
                Belum ada menu baru.
            </p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($produkBaru as $p)
                    <div class="bg-white rounded-lg border hover:shadow-md transition p-3 flex items-start gap-3">
                        @if($p->gambar)
                            <img src="{{ asset('storage/' . $p->gambar) }}"
                                 alt="{{ $p->nama }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 flex items-center justify-center bg-gray-100 rounded text-gray-400">
                                <i class="fa fa-image"></i>
                            </div>
                        @endif

                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded">Baru</span>
                                <small class="text-gray-400 text-[11px]">{{ $p->created_at->diffForHumans() }}</small>
                            </div>
                            <h3 class="text-sm font-semibold leading-tight mt-1">{{ $p->nama }}</h3>
                            <p class="text-xs text-gray-500 line-clamp-1">{{ $p->kategori }}</p>
                            <p class="text-[13px] text-green-700 font-medium">Rp{{ number_format($p->harga, 0, ',', '.') }}</p>
                            <a href="{{ route('customer.products.show', $p->id) }}"
                               class="text-[11px] text-green-600 hover:underline mt-1 inline-block">
                               Detail →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- === PRODUK SUPPLIER BARU === --}}
    <section class="mb-8">
        <h2 class="text-lg font-semibold text-green-700 mb-3 flex items-center gap-2">
            <i class="fa fa-store"></i> Produk Supplier Terbaru
        </h2>

        @if($produkSupplierBaru->isEmpty())
            <p class="text-gray-500 text-sm bg-white p-3 rounded shadow-sm text-center">
                Belum ada produk baru dari supplier.
            </p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($produkSupplierBaru as $s)
                    <div class="bg-white rounded-lg border hover:shadow-md transition p-3 flex items-start gap-3">
                        @if($s->gambar)
                            <img src="{{ asset('storage/' . $s->gambar) }}"
                                 alt="{{ $s->nama }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 flex items-center justify-center bg-gray-100 rounded text-gray-400">
                                <i class="fa fa-image"></i>
                            </div>
                        @endif

                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded">Supplier</span>
                                <small class="text-gray-400 text-[11px]">{{ $s->created_at->diffForHumans() }}</small>
                            </div>
                            <h3 class="text-sm font-semibold leading-tight mt-1">{{ $s->nama }}</h3>
                            <p class="text-xs text-gray-500 line-clamp-1">{{ $s->deskripsi ?? '-' }}</p>
                            <p class="text-[13px] text-green-700 font-medium">Rp{{ number_format($s->harga_jual, 0, ',', '.') }}</p>
                            <a href="{{ route('customer.products.show', $s->id) }}"
                               class="text-[11px] text-green-600 hover:underline mt-1 inline-block">
                               Lihat →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

</div>
@endsection
