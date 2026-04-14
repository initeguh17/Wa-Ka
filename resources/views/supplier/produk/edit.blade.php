@extends('layouts.supplier')
@section('title', 'Edit Produk')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-semibold mb-4">Edit Produk</h1>

    <form action="{{ route('supplier.produk.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="block font-medium">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border rounded p-2" rows="3">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block font-medium">Harga Awal</label>
                <input type="number" name="harga_awal" value="{{ old('harga_awal', $product->harga_awal) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Gambar Produk</label>
                @if($product->gambar)
                    <img src="{{ asset('storage/'.$product->gambar) }}" class="h-20 w-20 object-cover mb-2 rounded">
                @endif
                <input type="file" name="gambar" class="w-full border rounded p-2">
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
                Update Produk
            </button>
        </div>
    </form>
</div>
@endsection
