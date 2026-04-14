@extends('layouts.superadmin')
@section('title', 'Detail Produk Supplier')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Detail Produk Supplier</h1>

    <div class="bg-white p-6 rounded shadow space-y-4">
        <div class="flex gap-6">
            @if($product->gambar)
                <img src="{{ asset('storage/'.$product->gambar) }}" class="w-40 h-40 object-cover rounded">
            @else
                <div class="w-40 h-40 bg-gray-100 flex items-center justify-center text-gray-400">Tidak ada gambar</div>
            @endif

            <div>
                <h2 class="text-xl font-bold">{{ $product->nama }}</h2>
                <p class="text-gray-600 text-sm mb-2">{{ $product->kategori ?? 'Tanpa kategori' }}</p>
                <p><strong>Supplier:</strong> {{ $product->supplier->nama ?? '-' }}</p>
                <p><strong>Harga Awal:</strong> Rp{{ number_format($product->harga_awal,0,',','.') }}</p>
                <p><strong>Stok:</strong> {{ $product->stok }}</p>
                <p><strong>Status:</strong>
                    @if($product->status == 'disetujui')
                        <span class="text-green-600 font-semibold">Disetujui</span>
                    @elseif($product->status == 'ditolak')
                        <span class="text-red-600 font-semibold">Ditolak</span>
                    @else
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    @endif
                </p>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold mt-6 mb-2">Deskripsi</h3>
            <p class="text-gray-700">{{ $product->deskripsi ?? '-' }}</p>
        </div>

        @if($product->status == 'pending')
            <hr class="my-4">

            {{-- Form Persetujuan --}}
            <div class="flex flex-col md:flex-row gap-6">
                {{-- Form ACC --}}
                <form action="{{ route('superadmin.supplier-produk.approve', $product->id) }}" method="POST" class="bg-green-50 p-4 rounded border border-green-200 flex-1">
                    @csrf
                    <h3 class="font-semibold text-green-700 mb-2">Setujui Produk</h3>
                    <div class="mb-2">
                        <label class="block text-sm font-medium">Harga Jual</label>
                        <input type="number" name="harga_jual" value="{{ old('harga_jual') }}"
                               class="w-full border rounded p-2" required>
                        @error('harga_jual') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm font-medium">Catatan (opsional)</label>
                        <textarea name="catatan_admin" class="w-full border rounded p-2" rows="2">{{ old('catatan_admin') }}</textarea>
                    </div>
                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Setujui</button>
                </form>

                {{-- Form Tolak --}}
                <form action="{{ route('superadmin.supplier-produk.reject', $product->id) }}" method="POST" class="bg-red-50 p-4 rounded border border-red-200 flex-1">
                    @csrf
                    <h3 class="font-semibold text-red-700 mb-2">Tolak Produk</h3>
                    <div class="mb-2">
                        <label class="block text-sm font-medium">Alasan Penolakan</label>
                        <textarea name="catatan_admin" class="w-full border rounded p-2" rows="3" required>{{ old('catatan_admin') }}</textarea>
                        @error('catatan_admin') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Tolak</button>
                </form>
            </div>
        @else
            <div class="bg-gray-50 p-4 rounded border mt-4">
                <p><strong>Harga Jual:</strong>
                    {{ $product->harga_jual ? 'Rp'.number_format($product->harga_jual,0,',','.') : '-' }}
                </p>
                <p><strong>Catatan Admin:</strong> {{ $product->catatan_admin ?? '-' }}</p>
                <p><strong>Disetujui oleh:</strong> {{ $product->approvedBy->name ?? '-' }}</p>
                <p><strong>Tanggal:</strong> {{ $product->approved_at ? $product->approved_at->format('d M Y H:i') : '-' }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
