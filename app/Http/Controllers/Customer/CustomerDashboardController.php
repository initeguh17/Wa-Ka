<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\SupplierProduct;
use App\Models\Order;
use App\Models\Ulasan;
use App\Models\Favorit;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Produk Admin (Promo & Normal)
        $adminProducts = Product::with('promo')
            ->where('stok', '>', 0)
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($item) {
                $item->tipe = 'admin';
                return $item;
            });

        // Produk Supplier
        $supplierProducts = SupplierProduct::where('status', 'disetujui')
            ->where('stok', '>', 0)
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($item) {
                $item->slug = 'supplier-' . $item->id;
                $item->tipe = 'supplier';
                return $item;
            });

        return view('customer.dashboard', compact(
            'user',
            'adminProducts',
            'supplierProducts'
        ));
    }
}
