@extends('layouts.admin')
@section('title', 'Edit Promo')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-semibold mb-4">Edit Promo Produk</h1>

    <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-4">
            {{-- Produk --}}
            <div>
                <label class="font-medium">Produk</label>
                <select name="product_id" class="w-full border rounded p-2" required>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ $promo->product_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Judul --}}
            <div>
                <label class="font-medium">Judul Promo</label>
                <input type="text" name="judul" value="{{ old('judul', $promo->judul) }}" class="w-full border rounded p-2" required>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="font-medium">Deskripsi Promo</label>
                <textarea name="deskripsi" rows="3" class="w-full border rounded p-2" required>{{ old('deskripsi', $promo->deskripsi) }}</textarea>
            </div>

            {{-- Harga Promo --}}
            <div>
                <label class="font-medium">Harga Promo</label>
                <input type="number" step="0.01" name="harga_promo" value="{{ old('harga_promo', $promo->harga_promo) }}" class="w-full border rounded p-2" required>
            </div>

            {{-- Tanggal --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-medium">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', optional($promo->tanggal_mulai)->format('Y-m-d')) }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="font-medium">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', optional($promo->tanggal_selesai)->format('Y-m-d')) }}" class="w-full border rounded p-2">
                </div>
            </div>

            {{-- Hari Aktif --}}
            <div>
                <label class="font-medium">Hari Aktif (Opsional)</label>
                <select name="hari_aktif" class="w-full border rounded p-2">
                    <option value="">-- Tidak Ada (Gunakan Tanggal) --</option>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                        <option value="{{ $hari }}" {{ $promo->hari_aktif == $hari ? 'selected' : '' }}>
                            {{ $hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label class="font-medium">Status</label>
                <select name="status" class="w-full border rounded p-2">
                    <option value="aktif" {{ $promo->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $promo->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            {{-- Tombol --}}
            <div class="pt-3">
                <button class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Perbarui</button>
                <a href="{{ route('admin.promos.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection
