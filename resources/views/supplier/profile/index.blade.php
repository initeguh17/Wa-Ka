@extends('layouts.supplier')
@section('title', 'Profil Supplier')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-4 flex items-center gap-2">
        <i class="fa fa-user-circle text-emerald-600"></i> Profil Saya
    </h1>

    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full text-sm">
        <tr>
            <td class="font-semibold w-32">Nama</td>
            <td>: {{ $user->nama }}</td>
        </tr>
        <tr>
            <td class="font-semibold">Email</td>
            <td>: {{ $user->email }}</td>
        </tr>
        <tr>
            <td class="font-semibold">Telepon</td>
            <td>: {{ $user->telp ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-semibold">Alamat</td>
            <td>: {{ $user->alamat ?? '-' }}</td>
        </tr>
    </table>

    <a href="{{ route('supplier.profile.edit') }}"
       class="inline-block mt-4 px-4 py-2 bg-emerald-600 text-white rounded shadow text-sm">
        Edit Profil
    </a>
</div>
@endsection
