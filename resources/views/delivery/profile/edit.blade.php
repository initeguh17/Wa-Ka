@extends('layouts.delivery')
@section('title', 'Edit Profil')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-semibold text-emerald-800 mb-6 flex items-center gap-2">
        <i class="fa-solid fa-user-pen"></i> Edit Profil
    </h1>

    <form method="POST" action="{{ route('delivery.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <label class="block font-medium mb-1 text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                    class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-emerald-600 outline-none">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-1 text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-emerald-600 outline-none">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-1 text-gray-700">Nomor Telepon</label>
                <input type="text" name="telp" value="{{ old('telp', $user->telp) }}"
                    class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-emerald-600 outline-none">
                @error('telp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium mb-1 text-gray-700">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}"
                    class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-emerald-600 outline-none">
                @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block font-medium mb-1 text-gray-700">Password Baru (opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti"
                    class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-emerald-600 outline-none">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block font-medium mb-1 text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-emerald-600 outline-none">
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <a href="{{ route('delivery.profile.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-800">
                Batal
            </a>
            <button type="submit"
                class="px-4 py-2 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
