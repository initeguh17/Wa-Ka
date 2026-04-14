@extends('layouts.superadmin')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center space-x-4 mb-6">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->nama) }}&background=16a34a&color=fff&size=100" class="w-20 h-20 rounded-full border">
        <div>
            <h2 class="text-xl font-semibold">{{ $user->nama }}</h2>
            <p class="text-gray-600">{{ ucfirst($user->role) }}</p>
        </div>
    </div>

    <div class="space-y-3">
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Alamat:</strong> {{ $user->alamat ?? '-' }}</p>
        <p><strong>Telp:</strong> {{ $user->telp ?? '-' }}</p>
    </div>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('superadmin.profile.edit') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fa-solid fa-pen mr-1"></i> Edit Profil
        </a>
        <a href="{{ route('superadmin.profile.password') }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
            <i class="fa-solid fa-lock mr-1"></i> Ganti Password
        </a>
    </div>
</div>
@endsection
