@extends('layouts.admin')
@section('title', 'Laporan Produk Supplier')

@section('content')
<div class="max-w-7xl mx-auto p-6 bg-white rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-boxes text-green-600"></i>
        Laporan Produk Supplier
    </h1>

    {{-- Filter --}}
    <form method="GET" class="p-4 bg-gray-50 border rounded mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label class="font-medium">Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}"
                    class="w-full p-2 border rounded">
            </div>

            <div>
                <label class="font-medium">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}"
                    class="w-full p-2 border rounded">
            </div>

            <div>
                <label class="font-medium">Status</label>
                <select name="status" class="w-full p-2 border rounded">
                    <option value="semua">Semua Status</option>
                    <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                    <option value="disetujui" {{ request('status')=='disetujui'?'selected':'' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
                </select>
            </div>

            <div class="flex items-end">
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded w-full">
                    <i class="fa fa-filter"></i> Filter
                </button>
            </div>

        </div>
    </form>

    {{-- Tombol PDF --}}
    <div class="mb-4">
        <a href="{{ route('admin.laporan.supplier_produk-pdf', request()->query()) }}"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Supplier</th>
                    <th class="p-2 border">Nama Produk</th>
                    <th class="p-2 border">Harga Awal</th>
                    <th class="p-2 border">Harga Jual</th>
                    <th class="p-2 border">Stok</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Disetujui Oleh</th>
                    <th class="p-2 border">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td class="p-2 border">{{ $loop->iteration }}</td>
                    <td class="p-2 border">{{ $p->supplier->nama }}</td>
                    <td class="p-2 border">{{ $p->nama }}</td>
                    <td class="p-2 border">Rp {{ number_format($p->harga_awal,0,',','.') }}</td>
                    <td class="p-2 border">Rp {{ number_format($p->harga_jual,0,',','.') }}</td>
                    <td class="p-2 border">{{ $p->stok }}</td>
                    <td class="p-2 border">
                        <span class="px-2 py-1 text-white text-xs rounded
                            @if($p->status=='pending') bg-yellow-500
                            @elseif($p->status=='disetujui') bg-green-600
                            @else bg-red-500 @endif">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td class="p-2 border">
                        {{ $p->approvedBy->nama ?? '-' }}
                    </td>
                    <td class="p-2 border">
                        {{ $p->created_at->format('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="p-4 text-center text-gray-500">
                        Tidak ada produk supplier.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
