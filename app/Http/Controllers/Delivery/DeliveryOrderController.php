<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DeliveryOrderController extends Controller
{
    // 📦 Daftar pesanan yang dikirim untuk delivery
    public function index()
    {
        $orders = Order::where('status', 'dikirim')
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('delivery.orders.index', compact('orders'));
    }

    // 👁️ Detail pesanan
    public function show(Order $order)
    {
        $order->load(['items', 'user']);
        return view('delivery.orders.show', compact('order'));
    }

    // ✅ Tandai pesanan selesai
    public function markAsDone(Order $order)
    {
        $order->update(['status' => 'selesai']);
        return redirect()->route('delivery.orders.index')
            ->with('success', 'Pesanan berhasil ditandai selesai.');
    }
}
