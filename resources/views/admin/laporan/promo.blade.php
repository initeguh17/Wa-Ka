@extends('layouts.admin')
@section('title', 'Laporan Promo Produk')

@section('content')
<div class="p-6 bg-white rounded shadow max-w-7xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-tags text-green-600"></i>
        Laporan Promo Produk Admin
    </h1>

    {{-- Filter --}}
    <form method="GET" class="p-4 bg-gray-50 border rounded mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="font-semibold text-sm">Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}"
                       class="w-full p-2 border rounded focus:ring-green-500">
            </div>

            <div>
                <label class="font-semibold text-sm">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}"
                       class="w-full p-2 border rounded focus:ring-green-500">
            </div>

        </div>

        <div class="mt-4 flex gap-3">
            <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                <i class="fa fa-filter"></i> Filter
            </button>

            <a href="{{ route('admin.laporan.promo.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Reset
            </a>
        </div>
    </form>

    {{-- Tombol Export --}}
    <a href="{{ route('admin.laporan.promo-pdf', request()->all()) }}"
       class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 mb-4 inline-block">
        <i class="fa fa-file-pdf"></i> Export PDF
    </a>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Nama Produk</th>
                <th class="border p-2">Harga Awal</th>
                <th class="border p-2">Harga Promo</th>
                <th class="border p-2">Judul Promo</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Tanggal Promo</th>
            </tr>
            </thead>

            <tbody>
            @forelse($promos as $promo)
                <tr class="hover:bg-gray-50">

                    {{-- Nama Produk --}}
                    <td class="border p-2">{{ $promo->product->nama ?? 'Produk dihapus' }}</td>

                    {{-- Harga Awal --}}
                    <td class="border p-2">
                        Rp {{ number_format($promo->product->harga, 0, ',', '.') }}
                    </td>

                    {{-- Harga Promo --}}
                    <td class="border p-2 text-green-700 font-semibold">
                        Rp {{ number_format($promo->harga_promo, 0, ',', '.') }}
                    </td>

                    {{-- Judul Promo --}}
                    <td class="border p-2">{{ $promo->judul }}</td>

                    {{-- Status Promo --}}
                    <td class="border p-2 text-center">
                        @if($promo->is_active)
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Aktif</span>
                        @else
                            <span class="px-2 py-1 bg-gray-200 text-gray-600 rounded text-xs">Nonaktif</span>
                        @endif
                    </td>

                    {{-- Tanggal Promo --}}
                    <td class="border p-2">
                        {{ $promo->tanggal_mulai->format('d M Y') }}
                        –
                        {{ $promo->tanggal_selesai->format('d M Y') }}
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="text-center p-3 text-gray-500">
                        Tidak ada data promo.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>

</div>
@endsection
