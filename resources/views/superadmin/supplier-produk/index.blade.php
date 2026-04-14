@extends('layouts.superadmin')
@section('title', 'Verifikasi Produk Supplier')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    <h1 class="text-2xl font-semibold mb-6">Verifikasi Produk Supplier</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border text-sm">
            <thead class="bg-gray-100">
                <tr class="text-left">
                    <th class="p-2 border">No</th>
                    <th class="p-2 border">Nama Produk</th>
                    <th class="p-2 border">Supplier</th>
                    <th class="p-2 border">Harga Awal</th>
                    <th class="p-2 border">Harga Jual</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $key => $item)
                    <tr>
                        <td class="p-2 border">{{ $key+1 }}</td>
                        <td class="p-2 border font-medium">{{ $item->nama }}</td>
                        <td class="p-2 border">{{ $item->supplier->nama ?? '-' }}</td>
                        <td class="p-2 border">Rp{{ number_format($item->harga_awal,0,',','.') }}</td>
                        <td class="p-2 border">
                            {{ $item->harga_jual ? 'Rp'.number_format($item->harga_jual,0,',','.') : '-' }}
                        </td>
                        <td class="p-2 border">
                            @if($item->status == 'disetujui')
                                <span class="text-green-600 font-semibold">Disetujui</span>
                            @elseif($item->status == 'ditolak')
                                <span class="text-red-600 font-semibold">Ditolak</span>
                            @else
                                <span class="text-yellow-600 font-semibold">Pending</span>
                            @endif
                        </td>
                        <td class="p-2 border text-center">
                            <a href="{{ route('superadmin.supplier-produk.show', $item->id) }}"
                               class="text-blue-600 hover:underline">Lihat Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada produk supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
