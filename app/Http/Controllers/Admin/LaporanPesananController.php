<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LaporanPesananController extends Controller
{
    // 📄 Halaman laporan
    public function index(Request $request)
    {
        $query = Order::with('user')->orderBy('created_at', 'desc');

        // Filter tanggal
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // Filter status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        return view('admin.laporan.pesanan', compact('orders'));
    }

    // 📄 Export PDF (opsional)
    public function exportPdf(Request $request)
{
    $query = Order::with('user')->orderBy('created_at', 'desc');

    // Filter tanggal
    if ($request->filled('from')) {
        $query->whereDate('created_at', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('created_at', '<=', $request->to);
    }

    // Filter status
    if ($request->filled('status') && $request->status !== 'semua') {
        $query->where('status', $request->status);
    }

    $orders = $query->get();

    // Kirim juga $from dan $to ke view
    $from = $request->from;
    $to   = $request->to;

    $pdf = PDF::loadView('admin.laporan.pesanan-pdf', [
        'orders' => $orders,
        'from'   => $from,
        'to'     => $to,
    ])->setPaper('A4', 'portrait');

    return $pdf->stream('laporan-pesanan.pdf');
}

}
