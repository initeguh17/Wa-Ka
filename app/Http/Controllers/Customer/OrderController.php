<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Promo;
use App\Models\Product;
use App\Models\SupplierProduct;

class OrderController extends Controller
{
    /**
     * 🧾 Halaman daftar pesanan customer
     */
    public function index()
    {
        // Ambil semua pesanan milik user yang login
        $orders = Order::where('user_id', Auth::id())
            ->with([
                'items.productAdmin' => function ($q) {
                    $q->with('promo');
                },
                'items.productSupplier'
            ])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    /**
     * 🔍 Detail pesanan customer
     */
    public function show(Order $order)
    {
        // Pastikan customer hanya bisa melihat pesanan miliknya
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        // Ambil item dengan relasi produk admin & supplier
        $items = $order->items()->with(['productAdmin.promo', 'productSupplier'])->get();

        // Ambil kurir (tanpa ubah database) -> hanya ambil dari user dengan role 'delivery'
        $kurir = \App\Models\User::where('role', 'delivery')->first();

        return view('customer.orders.show', compact('order', 'items', 'kurir'));
    }
}
