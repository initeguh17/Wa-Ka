@extends('layouts.superadmin')
@section('title', 'Gaji Karyawan & Delivery')

@section('content')

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa fa-money-check-dollar text-emerald-700"></i>
                Gaji Karyawan & Delivery
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola data gaji admin, karyawan, dan delivery serta cetak laporan PDF.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('superadmin.gaji.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg shadow transition">
                <i class="fa fa-plus"></i>
                Tambah Gaji
            </a>

            <a href="{{ route('superadmin.gaji.pdf', request()->all()) }}"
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
                <label class="block text-sm font-semibold text-gray-700 mb-1">Role</label>
                <select name="role"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin / Karyawan</option>
                    <option value="delivery" {{ request('role') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date"
                       name="from"
                       value="{{ request('from') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Sampai Tanggal</label>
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

                <a href="{{ route('superadmin.gaji.index') }}"
                   class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition">
                    <i class="fa fa-rotate-left"></i>
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Total --}}
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 shadow-sm text-emerald-800">
        <p class="text-sm md:text-base">
            <span class="font-semibold">Total Gaji Dibayarkan:</span>
            Rp {{ number_format($totalGaji, 0, ',', '.') }}
        </p>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold">Role</th>
                        <th class="px-4 py-3 text-right font-semibold">Gaji Pokok</th>
                        <th class="px-4 py-3 text-right font-semibold">Bonus</th>
                        <th class="px-4 py-3 text-right font-semibold">Potongan</th>
                        <th class="px-4 py-3 text-right font-semibold">Total</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse($gajis as $gaji)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                {{ $gaji->tanggal }}
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $gaji->user->nama ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700 capitalize">
                                    {{ $gaji->user->role ?? '-' }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap text-gray-700">
                                Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap text-gray-700">
                                Rp {{ number_format($gaji->bonus, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap text-gray-700">
                                Rp {{ number_format($gaji->potongan, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap font-semibold text-gray-800">
                                Rp {{ number_format($gaji->total, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('superadmin.gaji.edit', $gaji->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white rounded-md transition">
                                        <i class="fa fa-pen"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('superadmin.gaji.destroy', $gaji->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus data gaji ini?')">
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
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                Belum ada data gaji.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $gajis->links() }}
    </div>
</div>

@endsection