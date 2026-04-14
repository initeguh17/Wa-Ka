<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DeliveryDashboardController extends Controller
{
    public function index()
    {
        // Ambil semua pesanan (karena tidak ada kolom delivery_id)
        $totalOrders     = Order::count();
        $inProgress      = Order::where('status', 'dikirim')->count();
        $completedOrders = Order::where('status', 'selesai')->count();
        $cancelledOrders = Order::where('status', 'dibatalkan')->count();

        // Ambil 5 pesanan terbaru (semua)
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Ambil semua user dengan role delivery (untuk daftar kurir)
        $deliveryUsers = \App\Models\User::where('role', 'delivery')->get();

        return view('delivery.dashboard', compact(
            'totalOrders',
            'inProgress',
            'completedOrders',
            'cancelledOrders',
            'recentOrders',
            'deliveryUsers'
        ));
    }
}
