@extends('layouts.admin')
@section('title', 'Daftar Promo')

@section('content')
<div class="p-6 bg-white rounded shadow">
    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-semibold">Daftar Promo</h1>
        <a href="{{ route('admin.promos.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            + Tambah Promo
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded mb-3">{{ session('success') }}</div>
    @endif

    <table class="w-full text-sm border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">#</th>
                <th class="p-2 border">Produk</th>
                <th class="p-2 border">Judul</th>
                <th class="p-2 border">Harga Promo</th>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Hari Aktif</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($promos as $p)
                <tr>
                    <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                    <td class="p-2 border">{{ $p->product->nama }}</td>
                    <td class="p-2 border">{{ $p->judul }}</td>
                    <td class="p-2 border">Rp{{ number_format($p->harga_promo, 0, ',', '.') }}</td>
                    <td class="p-2 border">
                        {{ $p->tanggal_mulai ? $p->tanggal_mulai->format('d M') : '-' }} -
                        {{ $p->tanggal_selesai ? $p->tanggal_selesai->format('d M') : '-' }}
                    </td>
                    <td class="p-2 border">{{ $p->hari_aktif ?? '-' }}</td>
                    <td class="p-2 border text-center">
                        @if($p->is_active)
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">Aktif</span>
                        @else
                            <span class="bg-gray-400 text-white px-2 py-1 rounded text-xs">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="p-2 border text-center space-x-1">
                        <a href="{{ route('admin.promos.edit', $p->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.promos.destroy', $p->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus promo ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4 text-gray-500">Belum ada promo.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $promos->links() }}
    </div>
</div>
@endsection
