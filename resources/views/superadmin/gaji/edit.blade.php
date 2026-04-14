@extends('layouts.superadmin')
@section('title','Edit Gaji')

@section('content')
<h1 class="text-xl font-semibold mb-4">Edit Data Gaji</h1>

<form action="{{ route('superadmin.gaji.update', $gaji->id) }}" method="POST"
      class="bg-white p-6 rounded shadow max-w-xl">
@csrf
@method('PUT')

    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Karyawan / Delivery</label>
        <select name="user_id" class="w-full border p-2 rounded" required>
            @foreach($karyawan as $k)
                <option value="{{ $k->id }}" {{ $k->id == $gaji->user_id ? 'selected' : '' }}>
                    {{ $k->name }} ({{ $k->role }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $gaji->tanggal }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Gaji Pokok</label>
        <input type="number" name="gaji_pokok" step="0.01"
               value="{{ $gaji->gaji_pokok }}"
               class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4 grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Bonus</label>
            <input type="number" name="bonus" step="0.01"
                   value="{{ $gaji->bonus }}"
                   class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Potongan</label>
            <input type="number" name="potongan" step="0.01"
                   value="{{ $gaji->potongan }}"
                   class="w-full border p-2 rounded">
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-semibold mb-1">Keterangan</label>
        <textarea name="keterangan" rows="3" class="w-full border p-2 rounded">
{{ $gaji->keterangan }}
        </textarea>
    </div>

    <button class="px-4 py-2 bg-emerald-700 text-white rounded shadow">
        Update
    </button>
</form>
@endsection
