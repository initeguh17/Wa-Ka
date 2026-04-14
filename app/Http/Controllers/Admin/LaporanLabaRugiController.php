<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pengeluaran;
use App\Models\Gaji;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanLabaRugiController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        // ========= 1. PENDAPATAN ADMIN (dari penjualan) =========
        $orders = Order::with(['user', 'items.productSupplier'])
            ->where('status', 'selesai')
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to))
            ->get();

        $omzetTotal      = 0; // total nilai penjualan (semua item)
        $pendapatanAdmin = 0; // bagian admin (produk admin + margin produk supplier)

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $subtotal = $item->harga * $item->quantity;
                $omzetTotal += $subtotal;

                if ($item->product_type === 'admin') {
                    // produk milik admin → seluruh subtotal masuk pendapatan admin
                    $pendapatanAdmin += $subtotal;
                } else {
                    // produk supplier → admin hanya ambil margin (harga_jual - harga_awal)
                    $hargaAwal = optional($item->productSupplier)->harga_awal ?? 0;
                    $margin    = ($item->harga - $hargaAwal) * $item->quantity;
                    $pendapatanAdmin += $margin;
                }
            }
        }

        // ========= 2. PENGELUARAN =========
        $pengeluaranQuery = Pengeluaran::query()
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('tanggal', '<=', $to));

        $pengeluaranTotal = $pengeluaranQuery->sum('jumlah');

        // breakdown per kategori
        $pengeluaranPerKategori = $pengeluaranQuery
            ->selectRaw('kategori, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->get();

        // ========= 3. GAJI =========
        $gajiQuery = Gaji::query()
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('tanggal', '<=', $to));

        // total gaji = gaji_pokok + bonus - potongan
        $gajiTotal = $gajiQuery->get()->sum(function ($g) {
            return ($g->gaji_pokok + $g->bonus) - $g->potongan;
        });

        // ========= 4. LABA / RUGI =========
        $totalBeban  = $pengeluaranTotal + $gajiTotal;
        $labaBersih  = $pendapatanAdmin - $totalBeban;

        return view('admin.laporan.laba_rugi', compact(
            'from',
            'to',
            'omzetTotal',
            'pendapatanAdmin',
            'pengeluaranTotal',
            'pengeluaranPerKategori',
            'gajiTotal',
            'totalBeban',
            'labaBersih'
        ));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        // (logic sama dengan index)
        $orders = Order::with(['user', 'items.productSupplier'])
            ->where('status', 'selesai')
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to))
            ->get();

        $omzetTotal      = 0;
        $pendapatanAdmin = 0;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $subtotal = $item->harga * $item->quantity;
                $omzetTotal += $subtotal;

                if ($item->product_type === 'admin') {
                    $pendapatanAdmin += $subtotal;
                } else {
                    $hargaAwal = optional($item->productSupplier)->harga_awal ?? 0;
                    $margin    = ($item->harga - $hargaAwal) * $item->quantity;
                    $pendapatanAdmin += $margin;
                }
            }
        }

        $pengeluaranQuery = Pengeluaran::query()
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('tanggal', '<=', $to));

        $pengeluaranTotal = $pengeluaranQuery->sum('jumlah');

        $pengeluaranPerKategori = $pengeluaranQuery
            ->selectRaw('kategori, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->get();

        $gajiQuery = Gaji::query()
            ->when($from, fn($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('tanggal', '<=', $to));

        $gajiTotal = $gajiQuery->get()->sum(function ($g) {
            return ($g->gaji_pokok + $g->bonus) - $g->potongan;
        });

        $totalBeban = $pengeluaranTotal + $gajiTotal;
        $labaBersih = $pendapatanAdmin - $totalBeban;

        $pdf = Pdf::loadView('admin.laporan.laba_rugi-pdf', compact(
                'from',
                'to',
                'omzetTotal',
                'pendapatanAdmin',
                'pengeluaranTotal',
                'pengeluaranPerKategori',
                'gajiTotal',
                'totalBeban',
                'labaBersih'
            ))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-laba-rugi.pdf');
    }
}
