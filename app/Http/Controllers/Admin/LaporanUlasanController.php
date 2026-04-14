<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UlasanProduk;
use App\Models\UlasanDelivery;
use App\Models\Product;
use App\Models\SupplierProduct;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanUlasanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'produk'); // default ulasan produk

        // ULASAN PRODUK
        $reviewsProduk = UlasanProduk::with(['user', 'order'])
                        ->when($request->from, fn($q) => $q->whereDate('created_at','>=', $request->from))
                        ->when($request->to, fn($q) => $q->whereDate('created_at','<=', $request->to))
                        ->orderBy('created_at', 'desc')
                        ->get();

        // ULASAN DELIVERY
        $reviewsDelivery = UlasanDelivery::with(['user','delivery','order'])
                        ->when($request->from, fn($q) => $q->whereDate('created_at','>=', $request->from))
                        ->when($request->to, fn($q) => $q->whereDate('created_at','<=', $request->to))
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('admin.laporan.ulasan', compact('tab', 'reviewsProduk', 'reviewsDelivery'));
    }

    // PDF Export (tab tetap dipakai)
    public function exportPdf(Request $request)
    {
        $tab = $request->get('tab', 'produk');

        if ($tab === 'produk') {
            $reviews = UlasanProduk::with(['user','order'])
                ->when($request->from, fn($q) => $q->whereDate('created_at','>=', $request->from))
                ->when($request->to, fn($q) => $q->whereDate('created_at','<=', $request->to))
                ->get();

            $pdf = PDF::loadView('admin.laporan.ulasan_pdf-produk', compact('reviews'))
                       ->setPaper('A4','portrait');

            return $pdf->stream('laporan-ulasan-produk.pdf');
        }

        if ($tab === 'delivery') {
            $reviews = UlasanDelivery::with(['user','delivery','order'])
                ->when($request->from, fn($q) => $q->whereDate('created_at','>=', $request->from))
                ->when($request->to, fn($q) => $q->whereDate('created_at','<=', $request->to))
                ->get();

            $pdf = PDF::loadView('admin.laporan.ulasan_pdf-delivery', compact('reviews'))
                       ->setPaper('A4','portrait');

            return $pdf->stream('laporan-ulasan-delivery.pdf');
        }

        abort(404);
    }
}
