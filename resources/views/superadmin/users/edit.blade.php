@extends('layouts.superadmin')

@section('title', 'Edit User')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-semibold mb-4">Edit User</h1>

    <form action="{{ route('superadmin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-3">
            {{-- Nama --}}
            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="w-full border p-2 rounded" required>
                @error('nama')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border p-2 rounded" required>
                @error('email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block font-medium">Password (opsional)</label>
                <input type="password" name="password" class="w-full border p-2 rounded">
                <input type="password" name="password_confirmation" class="w-full border p-2 rounded mt-1" placeholder="Konfirmasi password">
                <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                @error('password')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Role --}}
            <div>
                <label class="block font-medium">Role</label>
                <select name="role" class="w-full border p-2 rounded" required>
                    @foreach(['super admin','admin','customer','supplier','delivery'] as $role)
                        <option value="{{ $role }}" {{ old('role', $user->role) == $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block font-medium">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}" class="w-full border p-2 rounded">
            </div>

            {{-- Telepon --}}
            <div>
                <label class="block font-medium">Telp</label>
                <input type="text" name="telp" value="{{ old('telp', $user->telp) }}" class="w-full border p-2 rounded">
            </div>

            {{-- Tombol --}}
            <div class="pt-3">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Update
                </button>
                <a href="{{ route('superadmin.users.index') }}" class="ml-2 text-gray-600 hover:underline">Kembali</a>
            </div>
        </div>
    </form>
</div>
@endsection
