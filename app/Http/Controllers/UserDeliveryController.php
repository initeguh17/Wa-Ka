<?php

namespace App\Http\Controllers;

use App\Models\Order;

class UserDeliveryController extends Controller
{
    public function index()
    {
        $orders = \App\Models\Order::whereIn('status', ['dikirim', 'selesai'])
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('delivery.orders.index', compact('orders'));
    }


    public function show(Order $order)
    {
        $order->load(['items', 'user']);
        return view('delivery.orders.show', compact('order'));
    }

    public function markAsDone(Order $order)
    {
        $order->update(['status' => 'selesai']);
        return redirect()->route('delivery.orders.index')
            ->with('success', 'Pesanan telah ditandai selesai.');
    }
}
