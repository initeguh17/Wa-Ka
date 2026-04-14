@extends('layouts.customer')
@section('title', 'Ganti Password')

@section('content')
<div class="max-w-md mx-auto bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-semibold mb-6 text-gray-700">Ganti Password</h1>

    <form action="{{ route('customer.profile.updatePassword') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="block text-gray-600 mb-1">Password Lama</label>
                <input type="password" name="current_password" required
                       class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-gray-600 mb-1">Password Baru</label>
                <input type="password" name="new_password" required
                       class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-gray-600 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" required
                       class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500">
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
