@extends('layouts.admin')
@section('title', 'Laporan Pesanan')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-file-invoice text-green-600"></i>
        Laporan Pesanan Customer
    </h1>

    {{-- Filter --}}
    <form method="GET" class="p-4 bg-gray-50 rounded border mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label>Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}"
                    class="w-full p-2 border rounded">
            </div>

            <div>
                <label>Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}"
                    class="w-full p-2 border rounded">
            </div>

            <div>
                <label>Status</label>
                <select name="status" class="w-full p-2 border rounded">
                    <option value="semua">Semua Status</option>
                    <option value="menunggu" {{ request('status')=='menunggu'? 'selected':'' }}>Menunggu</option>
                    <option value="diproses" {{ request('status')=='diproses'? 'selected':'' }}>Diproses</option>
                    <option value="dikirim"  {{ request('status')=='dikirim'? 'selected':'' }}>Dikirim</option>
                    <option value="selesai"  {{ request('status')=='selesai'? 'selected':'' }}>Selesai</option>
                    <option value="dibatalkan"  {{ request('status')=='dibatalkan'? 'selected':'' }}>Dibatalkan</option>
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
        <a href="{{ route('admin.laporan.pesanan-pdf', request()->query()) }}"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>

    {{-- Tabel --}}
    <div class="overflow-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Nama Customer</th>
                    <th class="p-2 border">Total</th>
                    <th class="p-2 border">Metode Bayar</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                <tr>
                    <td class="p-2 border">{{ $loop->iteration }}</td>
                    <td class="p-2 border">{{ $o->user->nama }}</td>
                    <td class="p-2 border">Rp {{ number_format($o->total,0,',','.') }}</td>
                    <td class="p-2 border">{{ ucfirst($o->metode_bayar) }}</td>
                    <td class="p-2 border">
                        <span class="px-2 py-1 text-white text-xs rounded
                            @if($o->status=='menunggu') bg-yellow-500
                            @elseif($o->status=='diproses') bg-blue-500
                            @elseif($o->status=='dikirim') bg-indigo-500
                            @elseif($o->status=='selesai') bg-green-600
                            @else bg-red-500 @endif
                        ">
                            {{ ucfirst($o->status) }}
                        </span>
                    </td>
                    <td class="p-2 border">{{ $o->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">
                        Tidak ada data pesanan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
