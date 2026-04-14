@extends('layouts.delivery')
@section('title', 'Pesanan untuk Delivery')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-6">Pesanan untuk Delivery</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">{{ session('success') }}</div>
    @endif

    @if($orders->count())
        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Pelanggan</th>
                    <th class="p-2 border">Total (Setelah Promo)</th>
                    <th class="p-2 border">Tanggal</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @php
                        $statusColor = match($order->status) {
                            'dikirim' => 'bg-indigo-100 text-indigo-700',
                            'selesai' => 'bg-green-100 text-green-700',
                            default => 'bg-gray-100 text-gray-700',
                        };

                        // hitung total pesanan dengan memperhitungkan promo aktif
                        $total = 0;
                        $adaPromo = false;

                        foreach ($order->items as $item) {
                            if ($item->product_type === 'admin') {
                                $produk = \App\Models\Product::find($item->product_id);

                                if ($produk) {
                                    $promo = \App\Models\Promo::where('product_id', $produk->id)
                                        ->where('tanggal_mulai', '<=', now())
                                        ->where('tanggal_selesai', '>=', now())
                                        ->first();

                                    if ($promo) {
                                        $harga = $promo->harga_promo;
                                        $adaPromo = true;
                                    } else {
                                        $harga = $produk->harga_jual ?? $item->harga ?? 0;
                                    }
                                } else {
                                    $harga = $item->harga ?? 0;
                                }
                            } else {
                                // produk supplier
                                $produk = \App\Models\SupplierProduct::find($item->product_id);
                                $harga = $produk->harga_awal ?? $item->harga ?? 0;
                            }

                            $total += $harga * $item->quantity;
                        }
                    @endphp

                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                        <td class="p-2 border">{{ $order->user->nama }}</td>

                        <td class="p-2 border text-right">
                            @if($adaPromo)
                                <span class="text-red-600 font-semibold">
                                    Rp{{ number_format($total, 0, ',', '.') }}
                                </span>
                                <span class="ml-1 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Promo</span>
                            @else
                                <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                            @endif
                        </td>

                        <td class="p-2 border">{{ $order->created_at->format('d M Y H:i') }}</td>

                        <td class="p-2 border text-center">
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $statusColor }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="p-2 border text-center">
                            <a href="{{ route('delivery.orders.show', $order->id) }}"
                               class="text-blue-600 hover:underline">Lihat Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $orders->links() }}</div>
    @else
        <p class="text-gray-500 text-center py-8">Belum ada pesanan untuk delivery.</p>
    @endif
</div>
@endsection
