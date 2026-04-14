@extends('layouts.delivery')
@section('title', 'Ulasan Customer')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded-lg shadow-sm">
    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2 text-emerald-800">
        <i class="fa-solid fa-comments"></i> Ulasan Customer
    </h1>

    @if($reviews->isEmpty())
        <div class="py-10 text-center text-gray-500">
            Belum ada ulasan dari customer untuk pengantaran Anda.
        </div>
    @else
        <div class="space-y-4">
            @foreach($reviews as $r)
                <div class="p-4 border border-gray-100 rounded-lg bg-gray-50 hover:shadow transition">
                    {{-- Header: Customer + Rating --}}
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $r->user->name ?? 'Customer' }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $r->created_at->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div class="text-yellow-500 text-sm">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa{{ $i <= $r->rating ? ' fa-star' : ' fa-star-o' }}"></i>
                            @endfor
                        </div>
                    </div>

                    {{-- Komentar --}}
                    <p class="mt-3 text-gray-700 leading-relaxed">
                        {{ $r->komentar ?? 'Tidak ada komentar.' }}
                    </p>

                    {{-- Info Tambahan --}}
                    <div class="mt-3 text-sm text-gray-600">
                        <p>ID Pesanan: <span class="font-medium text-emerald-700">#{{ $r->order->id ?? '-' }}</span></p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
