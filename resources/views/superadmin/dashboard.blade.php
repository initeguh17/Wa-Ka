@extends('layouts.superadmin')

@section('title', 'Dashboard Super Admin')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
  {{-- Card Total User --}}
  <div class="bg-white shadow hover-lift p-5 rounded-lg">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-sm text-gray-600">Total Pengguna</h2>
        <p class="text-2xl font-bold">{{ \App\Models\User::count() }}</p>
      </div>
      <div class="bg-green-100 text-green-700 p-3 rounded-full">
        <i class="fa-solid fa-users text-xl"></i>
      </div>
    </div>
  </div>

  {{-- Card Total Admin --}}
  <div class="bg-white shadow hover-lift p-5 rounded-lg">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-sm text-gray-600">Admin</h2>
        <p class="text-2xl font-bold">{{ \App\Models\User::where('role', 'admin')->count() }}</p>
      </div>
      <div class="bg-blue-100 text-blue-700 p-3 rounded-full">
        <i class="fa-solid fa-user-shield text-xl"></i>
      </div>
    </div>
  </div>

  {{-- Card Total Supplier --}}
  <div class="bg-white shadow hover-lift p-5 rounded-lg">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-sm text-gray-600">Supplier</h2>
        <p class="text-2xl font-bold">{{ \App\Models\User::where('role', 'supplier')->count() }}</p>
      </div>
      <div class="bg-yellow-100 text-yellow-700 p-3 rounded-full">
        <i class="fa-solid fa-store text-xl"></i>
      </div>
    </div>
  </div>

  {{-- Card Total Customer --}}
  <div class="bg-white shadow hover-lift p-5 rounded-lg">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-sm text-gray-600">Customer</h2>
        <p class="text-2xl font-bold">{{ \App\Models\User::where('role', 'customer')->count() }}</p>
      </div>
      <div class="bg-purple-100 text-purple-700 p-3 rounded-full">
        <i class="fa-solid fa-user text-xl"></i>
      </div>
    </div>
  </div>
</div>

{{-- Grafik / Statistik Placeholder --}}
<div class="mt-8 bg-white p-6 rounded-lg shadow">
  <h2 class="text-lg font-semibold mb-3">Statistik Aktivitas Pengguna</h2>
  <p class="text-gray-600 text-sm">Grafik atau data statistik dapat ditampilkan di sini (misalnya jumlah login, pendaftaran, dsb.)</p>
  <div class="mt-4 h-40 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 italic">
    (Grafik belum ditambahkan)
  </div>
</div>
@endsection
