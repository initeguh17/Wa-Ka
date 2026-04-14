@extends('layouts.customer')
@section('title', 'Edit Profil')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-semibold mb-6 text-gray-700">Edit Profil</h1>

    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-600 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                    class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500" required>
            </div>

            <div>
                <label class="block text-gray-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500" required>
            </div>

            <div>
                <label class="block text-gray-600 mb-1">No. Telepon</label>
                <input type="text" name="telp" value="{{ old('telp', $user->telp) }}"
                    class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-gray-600 mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}"
                    class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-600 mb-1">Foto Profil</label>
                <input type="file" name="picture" class="w-full border p-2 rounded">
                @if($user->picture)
                    <img src="{{ asset('storage/' . $user->picture) }}" class="w-20 h-20 mt-2 rounded-full object-cover">
                @endif
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('customer.profile.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">Batal</a>
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
