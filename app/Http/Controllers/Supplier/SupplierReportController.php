<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\SupplierProduct;
use Illuminate\Support\Facades\Auth;

class SupplierReportController extends Controller
{
    public function index()
    {
        $supplierId = Auth::id();

        // Ambil semua order item yang berasal dari produk milik supplier login
        $orderItems = OrderItem::with(['order', 'productSupplier'])
            ->whereHas('productSupplier', function($q) use ($supplierId) {
                $q->where('user_id', $supplierId);
            })
            ->whereHas('order', function($q) {
                $q->where('status', 'selesai');
            })
            ->latest()
            ->get();

        // Hitung total statistik
        $totalSales = $orderItems->sum(fn($item) => $item->quantity);
        $totalRevenue = $orderItems->sum(fn($item) =>
            $item->productSupplier->harga_awal * $item->quantity
        );
        $totalOrders = $orderItems->groupBy('order_id')->count();

        return view('supplier.report.index', compact(
            'orderItems',
            'totalSales',
            'totalRevenue',
            'totalOrders'
        ));
    }
}
