@extends('layouts.delivery')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-semibold text-emerald-800 mb-6 flex items-center gap-2">
        <i class="fa-solid fa-user-circle"></i> Profil Saya
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div>
            <p class="text-gray-500">Nama Lengkap</p>
            <p class="font-medium text-gray-800">{{ $user->nama }}</p>
        </div>

        <div>
            <p class="text-gray-500">Email</p>
            <p class="font-medium text-gray-800">{{ $user->email }}</p>
        </div>

        <div>
            <p class="text-gray-500">Nomor Telepon</p>
            <p class="font-medium text-gray-800">{{ $user->telp ?? '-' }}</p>
        </div>

        <div>
            <p class="text-gray-500">Alamat</p>
            <p class="font-medium text-gray-800">{{ $user->alamat ?? '-' }}</p>
        </div>

        <div>
            <p class="text-gray-500">Role</p>
            <p class="font-medium text-gray-800 capitalize">{{ $user->role }}</p>
        </div>
    </div>

    <div class="mt-6 flex justify-end">
        <a href="{{ route('delivery.profile.edit') }}"
           class="px-4 py-2 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 transition shadow-sm">
            <i class="fa-solid fa-pen"></i> Edit Profil
        </a>
    </div>
</div>
@endsection
