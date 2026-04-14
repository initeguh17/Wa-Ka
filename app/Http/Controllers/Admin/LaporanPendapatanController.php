<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPendapatanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        // Ambil semua order selesai + relasi items dan supplier product
        $orders = Order::with(['user', 'items.productSupplier'])
            ->where('status', 'selesai')
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to))
            ->orderByDesc('created_at')
            ->get();

        $totalTransaksi   = $orders->count();
        $totalItemTerjual = 0;
        $omzetTotal       = 0; // total omzet (total penjualan)
        $pendapatanAdmin  = 0; // keuntungan admin (admin + margin supplier);

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $subtotal = $item->harga * $item->quantity;
                $totalItemTerjual += $item->quantity;
                $omzetTotal       += $subtotal;

                if ($item->product_type === 'admin') {
                    // Produk milik admin → seluruh subtotal masuk pendapatan admin
                    $pendapatanAdmin += $subtotal;
                } else {
                    // Produk supplier → admin hanya ambil margin (harga_jual - harga_awal)
                    $hargaAwal  = optional($item->productSupplier)->harga_awal ?? 0;
                    $margin     = ($item->harga - $hargaAwal) * $item->quantity;
                    $pendapatanAdmin += $margin;
                }
            }
        }

        return view('admin.laporan.pendapatan', compact(
            'orders',
            'from',
            'to',
            'totalTransaksi',
            'totalItemTerjual',
            'omzetTotal',
            'pendapatanAdmin',
        ));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        $orders = Order::with(['user', 'items.productSupplier'])
            ->where('status', 'selesai')
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to))
            ->orderByDesc('created_at')
            ->get();

        $totalTransaksi   = $orders->count();
        $totalItemTerjual = 0;
        $omzetTotal       = 0;
        $pendapatanAdmin  = 0;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $subtotal = $item->harga * $item->quantity;
                $totalItemTerjual += $item->quantity;
                $omzetTotal       += $subtotal;

                if ($item->product_type === 'admin') {
                    $pendapatanAdmin += $subtotal;
                } else {
                    $hargaAwal  = optional($item->productSupplier)->harga_awal ?? 0;
                    $margin     = ($item->harga - $hargaAwal) * $item->quantity;
                    $pendapatanAdmin += $margin;
                }
            }
        }

        $pdf = Pdf::loadView('admin.laporan.pendapatan-pdf', [
                'orders'           => $orders,
                'from'             => $from,
                'to'               => $to,
                'totalTransaksi'   => $totalTransaksi,
                'totalItemTerjual' => $totalItemTerjual,
                'omzetTotal'       => $omzetTotal,
                'pendapatanAdmin'  => $pendapatanAdmin,
            ])
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-pendapatan.pdf');
    }
}
