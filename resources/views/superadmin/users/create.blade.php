@extends('layouts.superadmin')

@section('title', 'Tambah User')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-semibold mb-4">Tambah User</h1>

    <form action="{{ route('superadmin.users.store') }}" method="POST">
        @csrf

        <div class="space-y-3">
            {{-- Nama --}}
            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="w-full border p-2 rounded" required>
                @error('nama')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border p-2 rounded" required>
                @error('email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block font-medium">Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded" required>
                <input type="password" name="password_confirmation" class="w-full border p-2 rounded mt-1" placeholder="Konfirmasi password">
                @error('password')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Role --}}
            <div>
                <label class="block font-medium">Role</label>
                <select name="role" class="w-full border p-2 rounded" required>
                    @foreach(['super admin','admin','customer','supplier','delivery'] as $role)
                        <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block font-medium">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat') }}" class="w-full border p-2 rounded">
            </div>

            {{-- Telepon --}}
            <div>
                <label class="block font-medium">Telp</label>
                <input type="text" name="telp" value="{{ old('telp') }}" class="w-full border p-2 rounded">
            </div>

            {{-- Tombol --}}
            <div class="pt-3">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Simpan
                </button>
                <a href="{{ route('superadmin.users.index') }}" class="ml-2 text-gray-600 hover:underline">Kembali</a>
            </div>
        </div>
    </form>
</div>
@endsection
