@extends('layouts.superadmin')
@section('title','Edit Pengeluaran')

@section('content')
<h1 class="text-xl font-semibold mb-4">Edit Pengeluaran</h1>

<form action="{{ route('superadmin.pengeluaran.update', $pengeluaran->id) }}"
      method="POST" class="bg-white p-6 rounded shadow">
@csrf
@method('PUT')

    <div class="mb-4">
        <label class="font-semibold">Kategori</label>
        <select name="kategori" class="w-full border p-2 rounded">
            <option value="bahan"  {{ $pengeluaran->kategori=='bahan' ? 'selected' : '' }}>Bahan</option>
            <option value="sewa"   {{ $pengeluaran->kategori=='sewa' ? 'selected' : '' }}>Sewa</option>
            <option value="listrik"{{ $pengeluaran->kategori=='listrik' ? 'selected' : '' }}>Listrik</option>
            <option value="lainnya"{{ $pengeluaran->kategori=='lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Keterangan</label>
        <input type="text" name="keterangan" value="{{ $pengeluaran->keterangan }}"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Jumlah</label>
        <input type="number" name="jumlah" step="0.01" value="{{ $pengeluaran->jumlah }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $pengeluaran->tanggal }}"
               class="w-full border p-2 rounded" required>
    </div>

    <button class="px-4 py-2 bg-emerald-700 text-white rounded">Update</button>
</form>
@endsection
