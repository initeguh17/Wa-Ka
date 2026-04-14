@extends('layouts.customer')
@section('title', 'Ulasan Pengguna')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-semibold mb-6 text-center">💬 Ulasan Pengguna</h1>

    {{-- Navigasi Tab --}}
    <div class="flex justify-center border-b mb-6 text-sm font-medium">
        <a href="{{ route('customer.reviews.index', ['tab' => 'produk']) }}"
           class="px-4 py-2 {{ request('tab', 'produk') == 'produk' ? 'border-b-2 border-green-600 text-green-600' : 'text-gray-600 hover:text-green-600' }}">
            🛍️ Ulasan Produk Saya
        </a>
        <a href="{{ route('customer.reviews.index', ['tab' => 'delivery']) }}"
           class="px-4 py-2 {{ request('tab') == 'delivery' ? 'border-b-2 border-green-600 text-green-600' : 'text-gray-600 hover:text-green-600' }}">
            🚚 Ulasan Delivery Saya
        </a>
        <a href="{{ route('customer.reviews.index', ['tab' => 'semua']) }}"
           class="px-4 py-2 {{ request('tab') == 'semua' ? 'border-b-2 border-green-600 text-green-600' : 'text-gray-600 hover:text-green-600' }}">
            🌍 Semua Ulasan Pengguna
        </a>
    </div>

    {{-- =========================== --}}
    {{-- Tab: Ulasan Produk Saya --}}
    {{-- =========================== --}}
    @if(request('tab', 'produk') === 'produk')
        @if($ulasanProduk->count())
            <div class="space-y-4">
                @foreach($ulasanProduk as $review)
                    @php
                        $produk = $review->product_type === 'admin'
                            ? \App\Models\Product::find($review->product_id)
                            : \App\Models\SupplierProduct::find($review->product_id);
                    @endphp
                    <div class="p-4 border rounded-md bg-gray-50 hover:bg-gray-100 transition">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-2">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800">{{ $produk->nama ?? 'Produk tidak ditemukan' }}</h3>
                                <p class="text-gray-500 text-sm capitalize">({{ $review->product_type }})</p>
                            </div>
                            <div class="flex text-yellow-400 text-base">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>

                        <p class="mt-3 text-gray-700">{{ $review->komentar ?? 'Tidak ada komentar.' }}</p>

                        <div class="mt-3 flex flex-col md:flex-row md:justify-between md:items-center gap-2 border-t pt-2">
                            <p class="text-xs text-gray-500">
                                Dibuat pada {{ $review->created_at->translatedFormat('d M Y H:i') }}
                            </p>
                            <div class="flex space-x-3">
                                <a href="{{ route('customer.reviews.edit', $review->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">✏️ Edit</a>
                                <form action="{{ route('customer.reviews.destroy', $review->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">🗑️ Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $ulasanProduk->links() }}</div>
        @else
            <p class="text-center text-gray-500 py-10">Belum ada ulasan produk.</p>
        @endif
    @endif

    {{-- =========================== --}}
    {{-- Tab: Ulasan Delivery Saya --}}
    {{-- =========================== --}}
    @if(request('tab') === 'delivery')
        @if($ulasanDelivery->count())
            <div class="space-y-4">
                @foreach($ulasanDelivery as $review)
                    <div class="p-4 border rounded-md bg-gray-50 hover:bg-gray-100 transition">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-2">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800">
                                    Kurir: {{ $review->delivery->nama ?? 'Tidak diketahui' }}
                                </h3>
                                <p class="text-gray-500 text-sm">Pesanan ID #{{ $review->order_id }}</p>
                            </div>
                            <div class="flex text-yellow-400 text-base">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>

                        <p class="mt-3 text-gray-700">{{ $review->komentar ?? 'Tidak ada komentar.' }}</p>

                        <div class="mt-3 flex flex-col md:flex-row md:justify-between md:items-center gap-2 border-t pt-2">
                            <p class="text-xs text-gray-500">
                                Dibuat pada {{ $review->created_at->translatedFormat('d M Y H:i') }}
                            </p>
                            <div class="flex space-x-3">
                                <a href="{{ route('customer.reviews.delivery.edit', $review->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">✏️ Edit</a>
                                <form action="{{ route('customer.reviews.delivery.destroy', $review->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus ulasan delivery ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">🗑️ Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $ulasanDelivery->links() }}</div>
        @else
            <p class="text-center text-gray-500 py-10">Belum ada ulasan delivery.</p>
        @endif
    @endif

    {{-- =========================== --}}
    {{-- Tab: Semua Ulasan Pengguna --}}
    {{-- =========================== --}}
    @if(request('tab') === 'semua')
        <div class="mb-4 text-center text-gray-600">Menampilkan semua ulasan dari seluruh pengguna.</div>

        @if($semuaProduk->count() || $semuaDelivery->count())
            <div class="space-y-6">
                {{-- Ulasan Produk --}}
                @foreach($semuaProduk as $review)
                    @php
                        $produk = $review->product_type === 'admin'
                            ? \App\Models\Product::find($review->product_id)
                            : \App\Models\SupplierProduct::find($review->product_id);
                        $user = \App\Models\User::find($review->user_id);
                    @endphp
                    <div class="p-4 border rounded-md bg-white hover:bg-gray-50 transition">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-2">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800">{{ $produk->nama ?? 'Produk tidak ditemukan' }}</h3>
                                <p class="text-gray-500 text-sm capitalize">({{ $review->product_type }})</p>
                            </div>
                            <div class="flex text-yellow-400 text-base">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>

                        <p class="mt-3 text-gray-700">{{ $review->komentar ?? 'Tidak ada komentar.' }}</p>

                        <div class="mt-3 flex flex-col md:flex-row md:justify-between md:items-center gap-2 border-t pt-2">
                            <div class="flex items-center gap-2">
                                <img src="{{ $user->picture ? asset('storage/'.$user->picture) : 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}"
                                     alt="User" class="w-8 h-8 rounded-full">
                                <p class="text-sm text-gray-700 font-medium">{{ $user->name ?? 'Pengguna' }}</p>
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ $review->created_at->translatedFormat('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach

                {{-- Ulasan Delivery --}}
                @foreach($semuaDelivery as $review)
                    @php
                        $delivery = $review->delivery ?? null;
                        $user = \App\Models\User::find($review->user_id);
                    @endphp
                    <div class="p-4 border rounded-md bg-white hover:bg-gray-50 transition">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-2">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800">Kurir: {{ $delivery->nama ?? 'Tidak diketahui' }}</h3>
                                <p class="text-gray-500 text-sm">Pesanan ID #{{ $review->order_id }}</p>
                            </div>
                            <div class="flex text-yellow-400 text-base">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>

                        <p class="mt-3 text-gray-700">{{ $review->komentar ?? 'Tidak ada komentar.' }}</p>

                        <div class="mt-3 flex flex-col md:flex-row md:justify-between md:items-center gap-2 border-t pt-2">
                            <div class="flex items-center gap-2">
                                <img src="{{ $user->picture ? asset('storage/'.$user->picture) : 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}"
                                     alt="User" class="w-8 h-8 rounded-full">
                                <p class="text-sm text-gray-700 font-medium">{{ $user->name ?? 'Pengguna' }}</p>
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ $review->created_at->translatedFormat('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $semuaProduk->links() }}
                {{ $semuaDelivery->links() }}
            </div>
        @else
            <p class="text-center text-gray-500 py-10">Belum ada ulasan dari pengguna lain.</p>
        @endif
    @endif
</div>
@endsection
