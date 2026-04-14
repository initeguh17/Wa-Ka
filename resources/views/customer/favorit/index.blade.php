@extends('layouts.customer')
@section('title', 'Favorit Saya')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded shadow">

    <h1 class="text-2xl font-semibold mb-4">Favorit Saya</h1>

    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    @if($favorits->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
            @foreach($favorits as $fav)
                @php
                    $product = $fav->product_type === 'supplier'
                        ? $fav->productSupplier
                        : $fav->productAdmin;
                @endphp

                @if($product)
                    <div class="bg-white border rounded-lg shadow hover-lift overflow-hidden">
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" class="w-full h-40 object-cover">
                        @else
                            <div class="h-40 bg-gray-100 flex items-center justify-center text-gray-400">No Image</div>
                        @endif

                        <div class="p-3">
                            <h3 class="font-semibold text-gray-800 line-clamp-1">{{ $product->nama }}</h3>
                            <p class="text-green-600 font-bold text-sm">Rp{{ number_format($product->harga ?? $product->harga_jual, 0, ',', '.') }}</p>

                            <form method="POST" action="{{ route('customer.favorit.destroy', $fav->id) }}"
                                  onsubmit="return confirm('Hapus dari favorit?')" class="mt-2">
                                @csrf @method('DELETE')
                                <button class="text-red-600 text-xs hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-500 py-10">Belum ada produk favorit.</p>
    @endif
</div>
@endsection
