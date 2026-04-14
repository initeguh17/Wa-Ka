@extends('layouts.superadmin')

@section('title', 'Edit Profil')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-semibold mb-4">Edit Profil</h1>

    <form action="{{ route('superadmin.profile.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-3">
            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="w-full border p-2 rounded" required>
                @error('nama') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border p-2 rounded" required>
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-medium">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}" class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-medium">Telp</label>
                <input type="text" name="telp" value="{{ old('telp', $user->telp) }}" class="w-full border p-2 rounded">
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan</button>
            <a href="{{ route('superadmin.profile.index') }}" class="ml-2 text-gray-600 hover:underline">Kembali</a>
        </div>
    </form>
</div>
@endsection
