<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class LaporanPengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user'])
            ->whereIn('status', ['diproses', 'dikirim', 'selesai'])
            ->orderBy('updated_at', 'desc');

        // Filter tanggal
        if ($request->from && $request->to) {
            $query->whereBetween('updated_at', [$request->from, $request->to]);
        }

        $orders = $query->get();

        return view('admin.laporan.pengiriman', compact('orders'));
    }

    public function exportPdf(Request $request)
    {
        $query = Order::with(['user'])
            ->whereIn('status', ['diproses', 'dikirim', 'selesai'])
            ->orderBy('updated_at', 'desc');

        // Filter tanggal (sama seperti halaman)
        if ($request->from && $request->to) {
            $query->whereBetween('updated_at', [$request->from, $request->to]);
        }

        $orders = $query->get();

        // Kirim ke view PDF
        $pdf = PDF::loadView('admin.laporan.pengiriman-pdf', [
            'orders' => $orders,
            'from' => $request->from,
            'to' => $request->to
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Pengiriman.pdf');
    }

}
