<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;          // ✅ Tambahkan ini
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanProdukTerjualController extends Controller
{
    // 📋 Halaman Web
    public function index(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        $items = OrderItem::with(['order', 'productAdmin', 'productSupplier'])
            ->whereHas('order', function ($q) use ($from, $to) {
                $q->where('status', 'selesai');

                if ($from) {
                    $q->whereDate('created_at', '>=', $from);
                }
                if ($to) {
                    $q->whereDate('created_at', '<=', $to);
                }
            })
            ->orderByDesc(
                DB::raw('(select created_at from orders where orders.id = order_items.order_id)')
            )
            ->get();

        // View yang benar
        return view('admin.laporan.produk_terjual', [
            'items' => $items,
            'from'  => $from,
            'to'    => $to,
        ]);
    }

    // 📄 PDF Export
    public function exportPdf(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        $items = OrderItem::with(['order', 'productAdmin', 'productSupplier'])
            ->whereHas('order', function ($q) use ($from, $to) {
                $q->where('status', 'selesai');

                if ($from) {
                    $q->whereDate('created_at', '>=', $from);
                }
                if ($to) {
                    $q->whereDate('created_at', '<=', $to);
                }
            })
            ->orderByDesc(
                DB::raw('(select created_at from orders where orders.id = order_items.order_id)')
            )
            ->get();

        // PDF view yang benar
        $pdf = Pdf::loadView('admin.laporan.produk_terjual-pdf', [
                'items' => $items,
                'from'  => $from,
                'to'    => $to,
            ])
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-produk-terjual.pdf');
    }
}
