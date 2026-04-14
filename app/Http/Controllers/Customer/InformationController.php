<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Promo;
use App\Models\SupplierProduct;

class InformationController extends Controller
{
    public function index()
    {
        // Produk promo aktif
        $promoProduk = Promo::with('product')
            ->whereDate('tanggal_selesai', '>=', now())
            ->orderBy('tanggal_mulai', 'desc')
            ->take(6)
            ->get();

        // Produk baru (admin & supplier)
        $produkBaru = Product::latest()->take(6)->get();
        $produkSupplierBaru = SupplierProduct::where('status', 'disetujui')
            ->latest()->take(6)->get();

        return view('customer.informasi.index', compact('promoProduk', 'produkBaru', 'produkSupplierBaru'));
    }
}
