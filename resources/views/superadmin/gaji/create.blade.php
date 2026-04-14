@extends('layouts.superadmin')
@section('title','Tambah Gaji')

@section('content')
<h1 class="text-xl font-semibold mb-4 flex items-center gap-2">
    <i class="fa fa-plus"></i> Tambah Data Gaji
</h1>

<form action="{{ route('superadmin.gaji.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-xl">
@csrf
    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Karyawan / Delivery</label>
        <select name="user_id" class="w-full border p-2 rounded" required>
            <option value="">-- Pilih --</option>
            @foreach($karyawan as $k)
                <option value="{{ $k->id }}">
                    {{ $k->nama }} ({{ $k->role }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Tanggal</label>
        <input type="date" name="tanggal" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Gaji Pokok</label>
        <input type="number" name="gaji_pokok" step="0.01" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4 grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Bonus</label>
            <input type="number" name="bonus" step="0.01" class="w-full border p-2 rounded" value="0">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Potongan</label>
            <input type="number" name="potongan" step="0.01" class="w-full border p-2 rounded" value="0">
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Keterangan</label>
        <textarea name="keterangan" rows="3" class="w-full border p-2 rounded"></textarea>
    </div>

    <button class="px-4 py-2 bg-emerald-700 text-white rounded shadow">
        Simpan
    </button>
</form>
@endsection
