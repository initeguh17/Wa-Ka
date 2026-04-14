@extends('layouts.superadmin')
@section('title','Tambah Pengeluaran')

@section('content')
<h1 class="text-xl font-semibold mb-4"><i class="fa fa-plus"></i> Tambah Pengeluaran</h1>

<form action="{{ route('superadmin.pengeluaran.store') }}" method="POST" class="bg-white p-6 rounded shadow">
@csrf
    <div class="mb-4">
        <label class="font-semibold">Kategori</label>
        <select name="kategori" class="w-full border p-2 rounded" required>
            <option value="">-- Pilih --</option>
            <option value="bahan">Bahan</option>
            <option value="sewa">Sewa</option>
            <option value="listrik">Listrik</option>
            <option value="lainnya">Lainnya</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Keterangan</label>
        <input type="text" name="keterangan" class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Jumlah</label>
        <input type="number" name="jumlah" step="0.01" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Tanggal</label>
        <input type="date" name="tanggal" class="w-full border p-2 rounded" required>
    </div>

    <button class="px-4 py-2 bg-emerald-700 text-white rounded">Simpan</button>
</form>
@endsection
