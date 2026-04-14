@extends('layouts.superadmin')
@section('title', 'Pengeluaran')

@section('content')

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa fa-wallet text-emerald-700"></i>
                Pengeluaran
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola data pengeluaran dan cetak laporan PDF.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('superadmin.pengeluaran.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg shadow transition">
                <i class="fa fa-plus"></i>
                Tambah Pengeluaran
            </a>

            <a href="{{ route('superadmin.pengeluaran.pdf', request()->all()) }}"
               target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">
                <i class="fa fa-file-pdf"></i>
                Cetak PDF
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 md:p-5">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                <select name="kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="bahan" {{ request('kategori') == 'bahan' ? 'selected' : '' }}>Bahan</option>
                    <option value="sewa" {{ request('kategori') == 'sewa' ? 'selected' : '' }}>Sewa</option>
                    <option value="listrik" {{ request('kategori') == 'listrik' ? 'selected' : '' }}>Listrik</option>
                    <option value="lainnya" {{ request('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Dari</label>
                <input type="date"
                       name="from"
                       value="{{ request('from') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Sampai</label>
                <input type="date"
                       name="to"
                       value="{{ request('to') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg shadow transition">
                    <i class="fa fa-filter"></i>
                    Filter
                </button>

                <a href="{{ route('superadmin.pengeluaran.index') }}"
                   class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition">
                    <i class="fa fa-rotate-left"></i>
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Total --}}
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 shadow-sm">
        <p class="text-sm md:text-base">
            <span class="font-semibold">Total Pengeluaran:</span>
            Rp {{ number_format($total, 0, ',', '.') }}
        </p>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Keterangan</th>
                        <th class="px-4 py-3 text-right font-semibold">Jumlah</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pengeluaran as $row)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                {{ $row->tanggal }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700 capitalize">
                                    {{ $row->kategori }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $row->keterangan }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-800 whitespace-nowrap">
                                Rp {{ number_format($row->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('superadmin.pengeluaran.edit', $row->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white rounded-md transition">
                                        <i class="fa fa-pen"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('superadmin.pengeluaran.destroy', $row->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs bg-red-600 hover:bg-red-700 text-white rounded-md transition">
                                            <i class="fa fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Data pengeluaran belum ada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $pengeluaran->links() }}
    </div>
</div>

@endsection