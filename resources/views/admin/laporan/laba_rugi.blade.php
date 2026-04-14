@extends('layouts.admin')
@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa fa-file-invoice-dollar text-green-600"></i>
        Laporan Laba Rugi
    </h1>

    {{-- Filter Periode --}}
    <form method="GET" class="p-4 bg-gray-50 border rounded mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}"
                       class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}"
                       class="w-full border p-2 rounded">
            </div>
            <div class="flex items-end">
                <button class="w-full px-4 py-2 bg-emerald-700 text-white rounded shadow">
                    Terapkan
                </button>
            </div>
        </div>
    </form>

    {{-- Ringkasan Angka Utama --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 text-sm">
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Omzet (Total Penjualan)</div>
            <div class="text-lg font-semibold">
                Rp {{ number_format($omzetTotal, 0, ',', '.') }}
            </div>
        </div>
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Pendapatan Admin</div>
            <div class="text-lg font-semibold text-emerald-700">
                Rp {{ number_format($pendapatanAdmin, 0, ',', '.') }}
            </div>
        </div>
        <div class="p-3 border rounded bg-gray-50">
            <div class="text-gray-500">Total Beban</div>
            <div class="text-lg font-semibold text-rose-700">
                Rp {{ number_format($totalBeban, 0, ',', '.') }}
            </div>
        </div>
        <div class="p-3 border rounded {{ $labaBersih >= 0 ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800' }}">
            <div class="text-gray-600">Laba / (Rugi) Bersih</div>
            <div class="text-lg font-bold">
                Rp {{ number_format($labaBersih, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Tombol Export PDF --}}
    <div class="mb-4">
        <a href="{{ route('admin.laporan.laba_rugi-pdf', ['from' => $from, 'to' => $to]) }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white text-sm rounded shadow">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>

    {{-- DETAIL LABA RUGI --}}
    <div class="border rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <tbody>
                {{-- Pendapatan --}}
                <tr class="bg-gray-100">
                    <td colspan="2" class="p-2 font-semibold">Pendapatan</td>
                </tr>
                <tr>
                    <td class="p-2 pl-6">Pendapatan dari Penjualan (bagian Admin)</td>
                    <td class="p-2 text-right">
                        Rp {{ number_format($pendapatanAdmin, 0, ',', '.') }}
                    </td>
                </tr>
                <tr class="font-semibold">
                    <td class="p-2 pl-4">Total Pendapatan</td>
                    <td class="p-2 text-right">
                        Rp {{ number_format($pendapatanAdmin, 0, ',', '.') }}
                    </td>
                </tr>

                {{-- Beban --}}
                <tr class="bg-gray-100">
                    <td colspan="2" class="p-2 font-semibold">Beban</td>
                </tr>

                {{-- Pengeluaran per kategori --}}
                @foreach($pengeluaranPerKategori as $p)
                    <tr>
                        <td class="p-2 pl-6">
                            Beban {{ ucfirst($p->kategori) }}
                        </td>
                        <td class="p-2 text-right">
                            Rp {{ number_format($p->total, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach

                {{-- Total pengeluaran --}}
                <tr>
                    <td class="p-2 pl-4 font-medium">Total Pengeluaran Operasional</td>
                    <td class="p-2 text-right font-medium">
                        Rp {{ number_format($pengeluaranTotal, 0, ',', '.') }}
                    </td>
                </tr>

                {{-- Gaji --}}
                <tr>
                    <td class="p-2 pl-6">Beban Gaji Karyawan & Delivery</td>
                    <td class="p-2 text-right">
                        Rp {{ number_format($gajiTotal, 0, ',', '.') }}
                    </td>
                </tr>

                {{-- Total beban --}}
                <tr class="font-semibold">
                    <td class="p-2 pl-4">Total Beban</td>
                    <td class="p-2 text-right">
                        Rp {{ number_format($totalBeban, 0, ',', '.') }}
                    </td>
                </tr>

                {{-- Laba Bersih --}}
                <tr class="{{ $labaBersih >= 0 ? 'bg-emerald-50' : 'bg-rose-50' }}">
                    <td class="p-2 font-bold">Laba / (Rugi) Bersih</td>
                    <td class="p-2 text-right font-bold">
                        Rp {{ number_format($labaBersih, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
@endsection
