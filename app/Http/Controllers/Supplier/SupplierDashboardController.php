<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\SupplierProduct;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierDashboardController extends Controller
{
    public function index()
    {
        $supplierId = auth()->id();   // ID user supplier yang sedang login

        // 1. Total produk milik supplier ini
        $totalProduk = SupplierProduct::where('user_id', $supplierId)->count();

        // 2. Produk yang sudah disetujui admin
        $produkDisetujui = SupplierProduct::where('user_id', $supplierId)
            ->where('status', 'disetujui')
            ->count();

        // 3. Stok menipis (misal stok 1–5, hanya yang disetujui)
        $stokMenipis = SupplierProduct::where('user_id', $supplierId)
            ->where('status', 'disetujui')
            ->where('stok', '>', 0)
            ->where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        // 4. Query dasar order_items untuk produk supplier ini (status order selesai)
        $orderItemsBase = OrderItem::with(['order.user', 'productSupplier'])
            ->where('product_type', 'supplier')
            ->whereHas('productSupplier', function ($q) use ($supplierId) {
                $q->where('user_id', $supplierId);
            })
            ->whereHas('order', function ($q) {
                $q->where('status', 'selesai');
            });

        // 5. Total qty terjual (semua produk supplier ini)
        $totalTerjual = (clone $orderItemsBase)->sum('quantity');

        // 6. Total pendapatan supplier (harga_awal * qty)
        $itemsForRevenue = (clone $orderItemsBase)->get();
        $totalPendapatan = 0;

        foreach ($itemsForRevenue as $item) {
            $hargaAwal = optional($item->productSupplier)->harga_awal ?? 0;
            $totalPendapatan += $hargaAwal * $item->quantity;
        }

        // 7. Pesanan terbaru (5 baris) untuk tabel di dashboard
        $pesananTerbaru = (clone $orderItemsBase)
            ->orderByDesc(
                DB::raw('(select created_at from orders where orders.id = order_items.order_id)')
            )
            ->take(5)
            ->get()
            ->map(function ($item) {
                $order   = $item->order;
                $product = $item->productSupplier;
                $hargaAwal = $product->harga_awal ?? 0;

                return (object) [
                    'created_at'    => $order?->created_at,
                    'customer_name' => optional($order->user)->name ?? '-',
                    'product_name'  => $product->nama ?? 'Produk sudah dihapus',
                    'qty'           => $item->quantity,
                    'pendapatan'    => $hargaAwal * $item->quantity,
                    'status'        => $order->status ?? '-',
                ];
            });

        return view('supplier.dashboard', compact(
            'totalProduk',
            'produkDisetujui',
            'totalTerjual',
            'totalPendapatan',
            'stokMenipis',
            'pesananTerbaru',
        ));
    }
}
