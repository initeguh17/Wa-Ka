@extends('layouts.admin')
@section('title', 'Laporan Menu Terlaris')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-fire text-red-600"></i> Laporan Menu Terlaris
    </h1>

    {{-- Filter --}}
    <form method="GET" class="p-4 bg-gray-50 border rounded mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium mb-1">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}"
                       class="w-full p-2 border rounded">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}"
                       class="w-full p-2 border rounded">
            </div>

            <div class="flex items-end">
                <button class="px-4 py-2 bg-green-600 text-white rounded shadow w-full">
                    Filter
                </button>
            </div>

        </div>
    </form>

    {{-- Tombol Export --}}
    <div class="flex gap-3 mb-4">
        <a href="{{ route('admin.laporan.menu_terlaris-pdf', ['from' => $from, 'to' => $to]) }}"
           class="px-4 py-2 bg-red-600 text-white rounded shadow text-sm">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>

    {{-- Tabel Data --}}
    <div class="overflow-auto rounded border">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-xs">
                <tr>
                    <th class="p-2 border w-16">No</th>
                    <th class="p-2 border text-left">Nama Menu</th>
                    <th class="p-2 border text-center w-40">Total Terjual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $row)
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border text-center">{{ $i + 1 }}</td>
                        <td class="p-2 border">{{ $row->product_name }}</td>
                        <td class="p-2 border text-center font-semibold text-green-700">
                            {{ $row->total_terjual }} pcs
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-4 text-center text-gray-500">
                            Tidak ada data untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
