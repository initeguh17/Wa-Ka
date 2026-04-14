@extends('layouts.admin')
@section('title', 'Laporan Ulasan')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-comments text-green-600"></i> Laporan Ulasan (Produk & Delivery)
    </h1>

    {{-- TAB --}}
    <div class="flex border-b mb-6">
        <a href="{{ route('admin.laporan.ulasan.index', ['tab'=>'produk']) }}"
           class="px-4 py-2 {{ $tab=='produk' ? 'border-b-2 border-green-600 text-green-600 font-semibold' : 'text-gray-500' }}">
            🛍️ Ulasan Produk
        </a>

        <a href="{{ route('admin.laporan.ulasan.index', ['tab'=>'delivery']) }}"
           class="px-4 py-2 {{ $tab=='delivery' ? 'border-b-2 border-green-600 text-green-600 font-semibold' : 'text-gray-500' }}">
            🚚 Ulasan Delivery
        </a>
    </div>

    {{-- FILTER --}}
    <form method="GET" class="p-4 bg-gray-50 border rounded mb-6">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="font-medium">Dari Tanggal</label>
                <input type="date" name="from" class="w-full border p-2 rounded"
                       value="{{ request('from') }}">
            </div>

            <div>
                <label class="font-medium">Sampai Tanggal</label>
                <input type="date" name="to" class="w-full border p-2 rounded"
                       value="{{ request('to') }}">
            </div>

            <div class="flex items-end">
                <button class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    <i class="fa fa-filter"></i> Filter
                </button>
            </div>

        </div>
    </form>

    {{-- PDF EXPORT --}}
    <a href="{{ route('admin.laporan.ulasan.pdf', request()->query()) }}"
       class="bg-red-600 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-red-700">
        <i class="fa fa-file-pdf"></i> Export PDF
    </a>

    {{-- TABEL UTAMA --}}
    <div class="overflow-auto">

        {{-- ========================= --}}
        {{--        ULASAN PRODUK      --}}
        {{-- ========================= --}}
        @if($tab == 'produk')
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border w-10 text-center">#</th>
                    <th class="p-2 border">Customer</th>
                    <th class="p-2 border">Produk</th>
                    <th class="p-2 border w-20 text-center">Rating</th>
                    <th class="p-2 border">Komentar</th>
                    <th class="p-2 border w-32">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reviewsProduk as $r)
                <tr>
                    <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                    <td class="p-2 border">{{ $r->user->nama }}</td>

                    {{-- Produk admin/supplier --}}
                    @php
                        if ($r->product_type == 'admin') {
                            $produk = \App\Models\Product::find($r->product_id);
                        } else {
                            $produk = \App\Models\SupplierProduct::find($r->product_id);
                        }
                    @endphp

                    <td class="p-2 border">{{ $produk->nama ?? 'Produk tidak ditemukan' }}</td>
                    <td class="p-2 border text-center">{{ $r->rating }} ⭐</td>
                    <td class="p-2 border">{{ $r->komentar }}</td>
                    <td class="p-2 border">{{ $r->created_at->format('d M Y') }}</td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500">
                        Tidak ada ulasan produk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @endif


        {{-- ========================= --}}
        {{--       ULASAN DELIVERY     --}}
        {{-- ========================= --}}
        @if($tab == 'delivery')
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border w-10 text-center">#</th>
                    <th class="p-2 border">Customer</th>
                    <th class="p-2 border">Kurir</th>
                    <th class="p-2 border w-20 text-center">Rating</th>
                    <th class="p-2 border">Komentar</th>
                    <th class="p-2 border w-32">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reviewsDelivery as $d)
                <tr>
                    <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                    <td class="p-2 border">{{ $d->user->nama }}</td>
                    <td class="p-2 border">{{ $d->delivery->nama }}</td>
                    <td class="p-2 border text-center">{{ $d->stars() }}</td>
                    <td class="p-2 border">{{ $d->komentar }}</td>
                    <td class="p-2 border">{{ $d->created_at->format('d M Y') }}</td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500">
                        Tidak ada ulasan delivery.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @endif

    </div>

</div>
@endsection
