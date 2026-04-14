@extends('layouts.supplier')
@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-semibold mb-4">Tambah Produk Baru</h1>

    <form action="{{ route('supplier.produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="space-y-4">
            <div>
                <label class="block font-medium">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="w-full border rounded p-2">
                @error('nama') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border rounded p-2" rows="3">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block font-medium">Harga Awal</label>
                <input type="number" name="harga_awal" value="{{ old('harga_awal') }}" class="w-full border rounded p-2">
                @error('harga_awal') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium">Stok</label>
                <input type="number" name="stok" value="{{ old('stok') }}" class="w-full border rounded p-2">
                @error('stok') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori') }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Gambar Produk</label>
                <input type="file" name="gambar" class="w-full border rounded p-2">
                @error('gambar') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
