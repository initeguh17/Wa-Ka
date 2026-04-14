@extends('layouts.admin')
@section('title', 'Semua Ulasan')

@section('content')
<div class="p-6 bg-white rounded shadow max-w-7xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-comments text-green-600"></i>
        Semua Ulasan Customer
    </h1>

    <form method="GET" class="mb-4 p-4 bg-gray-50 rounded border">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            {{-- Nama Customer --}}
            <div>
                <label class="text-sm">Nama Customer</label>
                <input type="text" name="product_name" value="{{ request('product_name') }}"
                    class="w-full border rounded p-2" placeholder="Cari nama customer...">
            </div>

            {{-- Rating --}}
            <div>
                <label class="text-sm">Rating</label>
                <select name="product_rating" class="w-full border rounded p-2">
                    <option value="">Semua</option>
                    @for($i=1;$i<=5;$i++)
                        <option value="{{ $i }}" {{ request('product_rating') == $i ? 'selected' : '' }}>
                            {{ $i }} Bintang
                        </option>
                    @endfor
                </select>
            </div>

            {{-- Tanggal Dari --}}
            <div>
                <label class="text-sm">Dari</label>
                <input type="date" name="product_from" value="{{ request('product_from') }}"
                    class="w-full border rounded p-2">
            </div>

            {{-- Tanggal Sampai --}}
            <div>
                <label class="text-sm">Sampai</label>
                <input type="date" name="product_to" value="{{ request('product_to') }}"
                    class="w-full border rounded p-2">
            </div>
        </div>

        <div class="mt-3 flex gap-3">
            <button class="px-4 py-2 bg-green-600 text-white rounded">Filter</button>
            <a href="{{ route('admin.reviews.index') }}" class="px-4 py-2 bg-gray-300 rounded">Reset</a>
        </div>
    </form>


    {{-- =============================== --}}
    {{--   BAGIAN 1 — ULASAN PRODUK      --}}
    {{-- =============================== --}}
    <h2 class="text-xl font-semibold mb-3 text-green-700">🛍️ Ulasan Produk</h2>

    <table class="w-full border text-sm mb-10">
        <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">Customer</th>
            <th class="border p-2">Order ID</th>
            <th class="border p-2">Produk</th>
            <th class="border p-2">Rating</th>
            <th class="border p-2">Komentar</th>
            <th class="border p-2">Tanggal</th>
        </tr>
        </thead>

        <tbody>
        @forelse($productReviews as $review)
            <tr class="hover:bg-gray-50">
                <td class="border p-2">{{ $review->user->nama }}</td>
                <td class="border p-2">#{{ $review->order_id }}</td>

                <td class="border p-2">
                    @if($review->product_type == 'admin')
                        Produk Admin (ID: {{ $review->product_id }})
                    @else
                        Produk Supplier (ID: {{ $review->product_id }})
                    @endif
                </td>

                <td class="border p-2 text-center">
                    @for($i=1; $i<=5; $i++)
                        <i class="fa fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                    @endfor
                </td>

                <td class="border p-2">{{ $review->komentar }}</td>

                <td class="border p-2 text-gray-500">
                    {{ $review->created_at->format('d M Y H:i') }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center p-3 text-gray-500">
                    Belum ada ulasan produk.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <form method="GET" class="mb-4 p-4 bg-gray-50 rounded border">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

            {{-- Nama Customer --}}
            <div>
                <label class="text-sm">Nama Customer</label>
                <input type="text" name="delivery_name" value="{{ request('delivery_name') }}"
                    class="w-full border rounded p-2" placeholder="Cari nama customer...">
            </div>

            {{-- Nama Kurir --}}
            <div>
                <label class="text-sm">Nama Kurir</label>
                <input type="text" name="kurir_name" value="{{ request('kurir_name') }}"
                    class="w-full border rounded p-2" placeholder="Cari nama kurir...">
            </div>

            {{-- Rating --}}
            <div>
                <label class="text-sm">Rating</label>
                <select name="delivery_rating" class="w-full border rounded p-2">
                    <option value="">Semua</option>
                    @for($i=1;$i<=5;$i++)
                        <option value="{{ $i }}" {{ request('delivery_rating') == $i ? 'selected' : '' }}>
                            {{ $i }} Bintang
                        </option>
                    @endfor
                </select>
            </div>

            {{-- Dari --}}
            <div>
                <label class="text-sm">Dari</label>
                <input type="date" name="delivery_from" value="{{ request('delivery_from') }}"
                    class="w-full border rounded p-2">
            </div>

            {{-- Sampai --}}
            <div>
                <label class="text-sm">Sampai</label>
                <input type="date" name="delivery_to" value="{{ request('delivery_to') }}"
                    class="w-full border rounded p-2">
            </div>
        </div>

        <div class="mt-3 flex gap-3">
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Filter</button>
            <a href="{{ route('admin.reviews.index') }}" class="px-4 py-2 bg-gray-300 rounded">Reset</a>
        </div>
    </form>


    {{-- =============================== --}}
    {{--   BAGIAN 2 — ULASAN DELIVERY    --}}
    {{-- =============================== --}}
    <h2 class="text-xl font-semibold mb-3 text-blue-700">🚚 Ulasan Delivery</h2>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">Customer</th>
            <th class="border p-2">Order ID</th>
            <th class="border p-2">Kurir</th>
            <th class="border p-2">Rating</th>
            <th class="border p-2">Komentar</th>
            <th class="border p-2">Tanggal</th>
        </tr>
        </thead>

        <tbody>
        @forelse($deliveryReviews as $review)
            <tr class="hover:bg-gray-50">

                <td class="border p-2">{{ $review->user->nama }}</td>
                <td class="border p-2">#{{ $review->order_id }}</td>

                <td class="border p-2">
                    {{ $review->delivery->nama ?? 'Kurir tidak ditemukan' }}
                </td>

                <td class="border p-2 text-center">
                    {!! $review->stars() !!}
                </td>

                <td class="border p-2">{{ $review->komentar }}</td>

                <td class="border p-2 text-gray-500">
                    {{ $review->created_at->format('d M Y H:i') }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center p-3 text-gray-500">
                    Belum ada ulasan delivery.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>
@endsection
