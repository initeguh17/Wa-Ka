@extends('layouts.supplier')
@section('title', 'Edit Profil Supplier')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-xl font-semibold mb-4 flex items-center gap-2">
        <i class="fa fa-user-edit text-emerald-600"></i> Edit Profil
    </h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('supplier.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="block text-sm font-semibold mb-1">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                   class="w-full p-2 border rounded" required>
        </div>

        <div class="mb-3">
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full p-2 border rounded" required>
        </div>

        <div class="mb-3">
            <label class="block text-sm font-semibold mb-1">Telepon</label>
            <input type="text" name="telp" value="{{ old('telp', $user->telp) }}"
                   class="w-full p-2 border rounded">
        </div>

        <div class="mb-3">
            <label class="block text-sm font-semibold mb-1">Alamat</label>
            <textarea name="alamat" class="w-full p-2 border rounded"
                      rows="3">{{ old('alamat', $user->alamat) }}</textarea>
        </div>

        <hr class="my-4">

        <h2 class="text-sm font-semibold mb-2">Ganti Password (opsional)</h2>

        <div class="mb-3">
            <label class="block text-sm mb-1">Password Baru</label>
            <input type="password" name="password" class="w-full p-2 border rounded">
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="w-full p-2 border rounded">
        </div>

        <button class="px-4 py-2 bg-emerald-600 text-white rounded shadow text-sm">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
