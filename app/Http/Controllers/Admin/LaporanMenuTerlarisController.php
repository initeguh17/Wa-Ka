<?php

namespace App\Http\Controllers\Admin;

use App\Models\OrderItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class LaporanMenuTerlarisController extends Controller
{
    public function index(Request $request)
{
    $from = $request->from;
    $to   = $request->to;

    // Ambil semua item pesanan selesai
    $items = \App\Models\OrderItem::with(['productAdmin', 'productSupplier'])
        ->whereHas('order', function ($q) use ($from, $to) {
            $q->where('status', 'selesai');

            if ($from) $q->whereDate('created_at', '>=', $from);
            if ($to)   $q->whereDate('created_at', '<=', $to);
        })
        ->get();

    // PROSES: gabungkan nama produk + total terjual
    $rekap = [];

    foreach ($items as $item) {

        // tentukan nama produk
        $nama = $item->product_type === 'admin'
                    ? ($item->productAdmin->nama ?? 'Produk Admin (hapus)')
                    : ($item->productSupplier->nama ?? 'Produk Supplier (hapus)');

        if (!isset($rekap[$nama])) {
            $rekap[$nama] = 0;
        }

        $rekap[$nama] += $item->quantity;
    }

    // ubah ke collection agar bisa di-sort
    $data = collect($rekap)
        ->map(function ($total, $nama) {
            return (object) [
                'product_name' => $nama,
                'total_terjual' => $total
            ];
        })
        ->sortByDesc('total_terjual')
        ->values();

    return view('admin.laporan.menu_terlaris', [
        'data' => $data,
        'from' => $from,
        'to'   => $to
    ]);
}

public function exportPdf(Request $request)
{
    $from = $request->from;
    $to   = $request->to;

    // Ambil semua item pesanan dengan status selesai + filter tanggal
    $items = OrderItem::with(['productAdmin', 'productSupplier'])
        ->whereHas('order', function ($q) use ($from, $to) {
            $q->where('status', 'selesai');

            if ($from) {
                $q->whereDate('created_at', '>=', $from);
            }
            if ($to) {
                $q->whereDate('created_at', '<=', $to);
            }
        })
        ->get();

    // Rekap total terjual per nama produk
    $rekap = [];

    foreach ($items as $item) {
        // Tentukan nama produk berdasarkan tipe
        $namaProduk = $item->product_type === 'admin'
            ? ($item->productAdmin->nama ?? 'Produk Admin (dihapus)')
            : ($item->productSupplier->nama ?? 'Produk Supplier (dihapus)');

        if (!isset($rekap[$namaProduk])) {
            $rekap[$namaProduk] = 0;
        }

        $rekap[$namaProduk] += $item->quantity;
    }

    // Ubah ke collection agar rapi & bisa di-sort
    $data = collect($rekap)
        ->map(function ($total, $nama) {
            return (object) [
                'product_name'  => $nama,
                'total_terjual' => $total,
            ];
        })
        ->sortByDesc('total_terjual')
        ->values();

    // Pastikan nama view sesuai: resources/views/admin/laporan/menu_terlaris/pdf.blade.php
    $pdf = Pdf::loadView('admin.laporan.menu_terlaris-pdf', compact('data', 'from', 'to'))
              ->setPaper('A4', 'portrait');

    return $pdf->stream('laporan-menu-terlaris-pdf');
}
}
