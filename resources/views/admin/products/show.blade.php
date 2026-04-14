@extends('layouts.admin')
@section('title', 'Detail Produk')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-semibold">Detail Produk</h1>
        <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:underline">← Kembali</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            @if($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama }}" class="rounded border">
            @else
                <div class="p-8 text-center border rounded bg-gray-50 text-gray-500">Tidak ada gambar</div>
            @endif
        </div>

        <div class="space-y-2">
            <p><span class="font-semibold">Nama:</span> {{ $product->nama }}</p>
            <p><span class="font-semibold">Harga:</span> Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
            <p><span class="font-semibold">Stok:</span> {{ $product->stok }}</p>
            <p><span class="font-semibold">Kategori:</span> {{ $product->kategori }}</p>
            <p><span class="font-semibold">Status:</span>
                <span class="px-2 py-1 rounded text-white {{ $product->status == 'aktif' ? 'bg-green-500' : 'bg-gray-400' }}">
                    {{ ucfirst($product->status) }}
                </span>
            </p>
            <p><span class="font-semibold">Slug:</span> {{ $product->slug }}</p>
        </div>
    </div>

    <div class="mt-6">
        <h2 class="font-semibold mb-1">Deskripsi Produk</h2>
        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $product->deskripsi }}</p>
    </div>
</div>
@endsection
