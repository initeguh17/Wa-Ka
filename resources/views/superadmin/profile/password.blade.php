@extends('layouts.superadmin')

@section('title', 'Ganti Password')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-semibold mb-4">Ganti Password</h1>

    <form action="{{ route('superadmin.profile.updatePassword') }}" method="POST">
        @csrf @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="block font-medium">Password Lama</label>
                <input type="password" name="current_password" class="w-full border p-2 rounded" required>
                @error('current_password')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium">Password Baru</label>
                <input type="password" name="new_password" class="w-full border p-2 rounded" required>
                @error('new_password')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" class="w-full border p-2 rounded" required>
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update Password</button>
            <a href="{{ route('superadmin.profile.index') }}" class="ml-2 text-gray-600 hover:underline">Kembali</a>
        </div>
    </form>
</div>
@endsection
