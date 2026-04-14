@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-semibold mb-4">Edit Produk</h1>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="space-y-3">
            <div>
                <label class="font-medium">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="font-medium">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="w-full border rounded p-2" required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-medium">Harga</label>
                    <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="font-medium">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" class="w-full border rounded p-2" required>
                </div>
            </div>

            <div>
                <label class="font-medium">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="font-medium">Gambar Produk</label>
                <input type="file" name="gambar" class="w-full border rounded p-2">
                @if($product->gambar)
                    <div class="mt-2">
                        <p class="text-sm text-gray-600 mb-1">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="Gambar Produk" class="h-32 rounded border">
                    </div>
                @endif
            </div>

            <div>
                <label class="font-medium">Status</label>
                <select name="status" class="w-full border rounded p-2">
                    <option value="aktif" {{ $product->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $product->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <button class="mt-4 bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Perbarui</button>
            <a href="{{ route('admin.products.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
