<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class AdminShippingController extends Controller
{
    // Tampilkan semua pesanan terkait pengiriman
    public function index()
    {
        // hanya pesanan yang sudah diproses sampai selesai
        $orders = Order::with('user')
            ->whereIn('status', ['diproses', 'dikirim', 'selesai'])
            ->latest()
            ->get();

        return view('admin.shipping.index', compact('orders'));
    }
}
