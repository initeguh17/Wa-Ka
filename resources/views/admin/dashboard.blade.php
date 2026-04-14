@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="min-h-screen bg-gray-50 p-4 md:p-6">
    

    {{-- Statistik utama --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-6">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-800">{{ $totalProducts }}</h3>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-box text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pesanan</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-800">{{ $totalOrders }}</h3>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 text-green-600">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Promo</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-800">{{ $totalPromos }}</h3>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-100 text-yellow-600">
                    <i class="fa-solid fa-tags text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-800">{{ $totalUsers }}</h3>
                </div>
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-100 text-purple-600">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik tambahan --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3 mb-6">
        {{-- Status pesanan --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Status Pesanan</h3>

            <div class="mt-5 space-y-5">
                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="text-gray-600">Pending</span>
                        <span class="font-semibold text-gray-800">{{ $pendingOrders }}</span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-yellow-400"
                             style="width: {{ $totalOrders > 0 ? ($pendingOrders / $totalOrders) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="text-gray-600">Diproses</span>
                        <span class="font-semibold text-gray-800">{{ $processingOrders }}</span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-blue-500"
                             style="width: {{ $totalOrders > 0 ? ($processingOrders / $totalOrders) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="text-gray-600">Selesai</span>
                        <span class="font-semibold text-gray-800">{{ $completedOrders }}</span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-green-500"
                             style="width: {{ $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan sistem --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Ringkasan Sistem</h3>

            <div class="mt-5 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <span class="text-sm text-gray-600">Total Pengguna</span>
                    <span class="font-bold text-gray-800">{{ $totalUsers }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <span class="text-sm text-gray-600">Total Promo</span>
                    <span class="font-bold text-gray-800">{{ $totalPromos }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <span class="text-sm text-gray-600">Total Ulasan</span>
                    <span class="font-bold text-gray-800">{{ $totalReviews ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Total Pengiriman</span>
                    <span class="font-bold text-gray-800">{{ $totalShipping ?? 0 }}</span>
                </div>
            </div>
        </div>

        {{-- Akses cepat --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Akses Cepat</h3>

            <div class="mt-5 grid gap-3">
                <a href="{{ route('admin.products.index') }}" class="flex items-center rounded-xl border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">
                    <i class="fa-solid fa-box-open mr-3"></i> Kelola Produk
                </a>
                <a href="{{ route('admin.promos.index') }}" class="flex items-center rounded-xl border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 transition">
                    <i class="fa-solid fa-tags mr-3"></i> Kelola Promo
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center rounded-xl border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                    <i class="fa-solid fa-bag-shopping mr-3"></i> Kelola Pesanan
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="flex items-center rounded-xl border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-pink-50 hover:text-pink-700 transition">
                    <i class="fa-solid fa-comments mr-3"></i> Kelola Ulasan
                </a>
                <a href="{{ route('admin.shipping.index') }}" class="flex items-center rounded-xl border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition">
                    <i class="fa-solid fa-truck-fast mr-3"></i> Kelola Pengiriman
                </a>
            </div>
        </div>
    </div>

    {{-- Produk terbaru --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100 mb-6">
        <div class="mb-5 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-800">Produk Terbaru</h3>
            <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse($latestProducts as $product)
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-md transition">
                    <div class="h-52 w-full bg-gray-100">
                        @if(!empty($product->image))
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="h-full w-full object-cover">
                        @elseif(!empty($product->gambar))
                            <img src="{{ asset('storage/' . $product->gambar) }}"
                                 alt="{{ $product->name ?? $product->nama }}"
                                 class="h-full w-full object-cover">
                        @else
                            <img src="https://via.placeholder.com/600x400?text=No+Image"
                                 alt="No Image"
                                 class="h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="p-4">
                        <h4 class="text-lg font-bold text-gray-800">
                            {{ $product->name ?? $product->nama }}
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            {{ \Illuminate\Support\Str::limit($product->description ?? $product->deskripsi, 70) }}
                        </p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-base font-bold text-blue-600">
                                Rp {{ number_format($product->price ?? $product->harga ?? 0, 0, ',', '.') }}
                            </span>
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                Produk
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-gray-50 py-10 text-center text-gray-500">
                    Belum ada produk.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pesanan terbaru --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
        <div class="mb-5 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-800">Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">#</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($latestOrders as $order)
                        @php
                            $status = strtolower($order->status ?? '');

                            $statusClass = match($status) {
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'processing' => 'bg-blue-100 text-blue-700',
                                'completed', 'selesai' => 'bg-green-100 text-green-700',
                                'cancelled', 'dibatalkan' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm font-semibold text-gray-700">#{{ $order->id }}</td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ $order->user->name ?? $order->user->nama ?? 'User' }}</td>
                            <td class="px-4 py-4 text-sm font-semibold text-gray-800">
                                Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-sm">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($order->status ?? '-') }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                {{ $order->created_at ? $order->created_at->format('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection