<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SupplierProduct;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class LaporanStokBarangController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->jenis ?? 'all'; // all, admin, supplier

        // Ambil data produk admin
        $adminItems = collect();
        if ($jenis === 'all' || $jenis === 'admin') {
            $adminItems = Product::select('id', 'nama', 'stok', 'harga', 'kategori')
                ->get()
                ->map(function ($p) {
                    return (object) [
                        'sumber'   => 'Admin',
                        'nama'     => $p->nama,
                        'kategori' => $p->kategori,
                        'stok'     => (int) $p->stok,
                        'harga'    => (float) $p->harga,
                    ];
                });
        }

        // Ambil data produk supplier (hanya yang disetujui)
        $supplierItems = collect();
        if ($jenis === 'all' || $jenis === 'supplier') {
            $supplierItems = SupplierProduct::select('id', 'nama', 'stok', 'harga_jual')
                ->where('status', 'disetujui')
                ->get()
                ->map(function ($p) {
                    return (object) [
                        'sumber'   => 'Supplier',
                        'nama'     => $p->nama,
                        'kategori' => '-', // kalau tidak ada kategori di tabel supplier
                        'stok'     => (int) $p->stok,
                        'harga'    => (float) $p->harga_jual,
                    ];
                });
        }

        // Gabungkan
        $items = $adminItems->merge($supplierItems)
            ->sortBy('nama')
            ->values();

        // Hitung total
        $totalProduk = $items->count();
        $totalStok   = $items->sum('stok');

        return view('admin.laporan.stok_barang', compact(
            'items',
            'jenis',
            'totalProduk',
            'totalStok'
        ));
    }

    public function exportPdf(Request $request)
    {
        $jenis = $request->jenis ?? 'all';

        $adminItems = collect();
        if ($jenis === 'all' || $jenis === 'admin') {
            $adminItems = Product::select('id', 'nama', 'stok', 'harga', 'kategori')
                ->get()
                ->map(function ($p) {
                    return (object) [
                        'sumber'   => 'Admin',
                        'nama'     => $p->nama,
                        'kategori' => $p->kategori,
                        'stok'     => (int) $p->stok,
                        'harga'    => (float) $p->harga,
                    ];
                });
        }

        $supplierItems = collect();
        if ($jenis === 'all' || $jenis === 'supplier') {
            $supplierItems = SupplierProduct::select('id', 'nama', 'stok', 'harga_jual')
                ->where('status', 'disetujui')
                ->get()
                ->map(function ($p) {
                    return (object) [
                        'sumber'   => 'Supplier',
                        'nama'     => $p->nama,
                        'kategori' => '-',
                        'stok'     => (int) $p->stok,
                        'harga'    => (float) $p->harga_jual,
                    ];
                });
        }

        $items = $adminItems->merge($supplierItems)
            ->sortBy('nama')
            ->values();

        $totalProduk = $items->count();
        $totalStok   = $items->sum('stok');

        $pdf = Pdf::loadView('admin.laporan.stok_barang-pdf', [
                'items'       => $items,
                'jenis'       => $jenis,
                'totalProduk' => $totalProduk,
                'totalStok'   => $totalStok,
            ])
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-stok-barang.pdf');
    }
}
