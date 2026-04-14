<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders   = Order::count();
        $totalPromos   = Promo::count();
        $totalUsers    = User::count();

        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        $latestProducts = Product::latest()->take(6)->get();
        $latestOrders   = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalPromos',
            'totalUsers',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'latestProducts',
            'latestOrders',
        ));
    }
}
