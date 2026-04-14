@extends('layouts.customer')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-700">Profil Saya</h1>
        <a href="{{ route('customer.profile.edit') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
           <i class="fa fa-edit mr-1"></i> Edit Profil
        </a>
    </div>

    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
        {{-- Foto Profil --}}
        <div class="flex flex-col items-center">
            @if($user->picture)
                <img src="{{ asset('storage/' . $user->picture) }}"
                     class="w-32 h-32 object-cover rounded-full border">
            @else
                <div class="w-32 h-32 flex items-center justify-center rounded-full bg-gray-200 text-gray-500">
                    <i class="fa fa-user text-3xl"></i>
                </div>
            @endif
            <p class="mt-3 text-gray-500 text-sm">Customer</p>
        </div>

        {{-- Data Profil --}}
        <div class="flex-1 space-y-3">
            <div>
                <p class="text-gray-500">Nama Lengkap</p>
                <p class="font-medium">{{ $user->nama }}</p>
            </div>
            <div>
                <p class="text-gray-500">Email</p>
                <p class="font-medium">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-gray-500">No. Telepon</p>
                <p class="font-medium">{{ $user->telp ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-500">Alamat</p>
                <p class="font-medium">{{ $user->alamat ?? '-' }}</p>
            </div>

            <div class="pt-4">
                <a href="{{ route('customer.profile.password') }}"
                   class="text-green-700 hover:underline font-medium">
                   Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
