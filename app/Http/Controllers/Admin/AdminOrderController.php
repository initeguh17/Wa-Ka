<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // 📋 Tampilkan semua pesanan
    public function index()
    {
        $orders = Order::with(['items', 'user'])->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }


    // 👁️ Lihat detail pesanan
    public function show(Order $order)
    {
        $order->load(['items', 'user']);
        return view('admin.orders.show', compact('order'));
    }


    // 🔁 Update status pesanan
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,dikirim,selesai,dibatalkan',
        ]);

        $order->update(['status' => $request->status]);

        // Tidak perlu ubah tabel, cukup ubah status saja
        if ($request->status === 'dikirim') {
            // Bisa tambahkan timestamp opsional untuk log
            $order->update(['updated_at' => now()]);
        }

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

}
