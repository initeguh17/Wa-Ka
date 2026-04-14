@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded-lg shadow">
    <h1 class="text-2xl font-semibold mb-6">Detail Pesanan</h1>

    {{-- Informasi Umum --}}
    <div class="mb-4 space-y-1">
        <p><strong>Nama Pelanggan:</strong> {{ $order->user->nama }}</p>
        <p><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
        <p><strong>Status:</strong>
            <span class="px-2 py-1 rounded text-xs font-medium
                {{ $order->status === 'selesai' ? 'bg-green-100 text-green-700' :
                   ($order->status === 'dikirim' ? 'bg-indigo-100 text-indigo-700' :
                   ($order->status === 'diproses' ? 'bg-blue-100 text-blue-700' :
                   ($order->status === 'dibatalkan' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'))) }}">
                {{ ucfirst($order->status) }}
            </span>
        </p>
    </div>

    {{-- Form Update Manual (opsional) --}}
    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="mb-6">
        @csrf
        @method('PUT')
        <label for="status" class="font-medium">Ubah Status:</label>
        <select name="status" id="status" class="border rounded p-2">
            @foreach(['menunggu','diproses','dikirim','selesai','dibatalkan'] as $status)
                <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        <button type="submit"
                class="ml-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>

    {{-- Tombol Aksi Otomatis --}}
    @if(in_array($order->status, ['menunggu', 'diproses']))
        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" id="statusForm">
            @csrf
            @method('PUT')

            @php
                $nextStatus = $order->status === 'menunggu' ? 'diproses' : 'dikirim';
                $label = $order->status === 'menunggu' ? '✅ ACC Pesanan' : '🚚 Kirim ke Delivery';
                $color = $order->status === 'menunggu' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-indigo-600 hover:bg-indigo-700';
                $message = $order->status === 'menunggu'
                    ? 'Yakin ingin meng-ACC pesanan ini?'
                    : 'Yakin ingin mengirim pesanan ini ke delivery?';
            @endphp

            <input type="hidden" name="status" value="{{ $nextStatus }}">

            <button type="button"
                onclick="confirmAction('{{ $message }}')"
                class="{{ $color }} text-white px-4 py-2 rounded mb-6">
                {{ $label }}
            </button>
        </form>
    @endif

    {{-- Daftar Produk --}}
    <h2 class="text-lg font-semibold mb-3">Daftar Produk</h2>
    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Nama Produk</th>
                <th class="p-2 text-center">Jenis</th>
                <th class="p-2 text-center">Jumlah</th>
                <th class="p-2 text-right">Harga</th>
                <th class="p-2 text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($order->items as $item)
                @php
                    $produk = $item->productAdmin ?? $item->productSupplier;
                    $isPromo = false;
                    $harga = $item->harga ?? 0;

                    if ($item->product_type === 'admin' && $produk) {
                        $promo = \App\Models\Promo::where('product_id', $produk->id)
                            ->where('tanggal_mulai', '<=', now())
                            ->where('tanggal_selesai', '>=', now())
                            ->first();
                        if ($promo) {
                            $isPromo = true;
                            $harga = $promo->harga_promo;
                        } else {
                            $harga = $produk->harga_jual ?? $item->harga ?? 0;
                        }
                    } elseif ($item->product_type === 'supplier' && $produk) {
                        $harga = $produk->harga_awal ?? $item->harga ?? 0;
                    }

                    $subtotal = $harga * $item->quantity;
                    $total += $subtotal;
                @endphp

                <tr class="border-t">
                    <td class="p-2">
                        {{ $produk->nama ?? 'Produk tidak ditemukan' }}
                        @if($isPromo)
                            <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Promo</span>
                        @endif
                    </td>
                    <td class="p-2 text-center capitalize">{{ $item->product_type }}</td>
                    <td class="p-2 text-center">{{ $item->quantity }}</td>
                    <td class="p-2 text-right">
                        @if($isPromo && isset($produk->harga_jual))
                            <span class="text-gray-400 line-through mr-1">
                                Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}
                            </span>
                        @endif
                        <span class="{{ $isPromo ? 'text-red-600 font-semibold' : '' }}">
                            Rp{{ number_format($harga, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="p-2 text-right font-semibold">
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-gray-50 border-t">
            <tr>
                <td colspan="4" class="p-2 text-right font-semibold">Total Pembayaran:</td>
                <td class="p-2 text-right font-bold text-green-700">
                    Rp{{ number_format($total, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>
</div>

{{-- JavaScript Konfirmasi --}}
<script>
function confirmAction(message) {
    if (confirm(message)) {
        document.getElementById('statusForm').submit();
    }
}
</script>
@endsection
