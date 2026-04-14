@extends('layouts.customer')
@section('title', 'Beri Ulasan Produk')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-semibold mb-4">📝 Beri Ulasan Produk</h1>

    {{-- Informasi Produk --}}
    @php
        $produk = $type === 'admin'
            ? \App\Models\Product::find($product_id)
            : \App\Models\SupplierProduct::find($product_id);
    @endphp
    <div class="mb-4 border rounded p-3 bg-gray-50">
        <p class="font-medium">{{ $produk->nama ?? 'Produk tidak ditemukan' }}</p>
        <p class="text-sm text-gray-500 capitalize">Jenis: {{ $type }}</p>
    </div>

    {{-- Form Ulasan --}}
    <form action="{{ route('customer.reviews.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product_id }}">
        <input type="hidden" name="product_type" value="{{ $type }}">
        <input type="hidden" name="order_id" value="{{ $order_id ?? null }}">

        {{-- Rating --}}
        <div>
            <label class="block font-medium mb-1">Penilaian:</label>
            <div class="flex space-x-1 text-yellow-400 text-xl" id="ratingStars">
                @for($i = 1; $i <= 5; $i++)
                    <i class="far fa-star cursor-pointer" data-value="{{ $i }}"></i>
                @endfor
            </div>
            <input type="hidden" name="rating" id="ratingValue" required>
        </div>

        {{-- Komentar --}}
        <div>
            <label class="block font-medium mb-1">Komentar:</label>
            <textarea name="komentar" rows="4"
                      class="w-full border rounded p-2 focus:ring-green-500 focus:outline-none"
                      placeholder="Tulis pengalaman Anda..."></textarea>
        </div>

        {{-- Tombol --}}
        <div class="text-right">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Kirim Ulasan
            </button>
        </div>
    </form>
</div>

{{-- Script untuk klik bintang --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const stars = document.querySelectorAll("#ratingStars i");
    const ratingValue = document.getElementById("ratingValue");
    stars.forEach(star => {
        star.addEventListener("click", () => {
            const value = star.getAttribute("data-value");
            ratingValue.value = value;
            stars.forEach(s => s.classList.remove("fas"));
            for (let i = 0; i < value; i++) stars[i].classList.add("fas");
        });
    });
});
</script>
@endsection
