<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DeliveryReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $orders = Order::where('status', 'selesai')
            ->when($start && $end, fn($q) => $q->whereBetween('updated_at', [$start, $end]))
            ->with('user')
            ->latest()
            ->get();

        return view('delivery.report.index', compact('orders', 'start', 'end'));
    }

    public function exportPdf(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $orders = Order::where('status', 'selesai')
            ->when($start && $end, fn($q) => $q->whereBetween('updated_at', [$start, $end]))
            ->with('user')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('delivery.report.pdf', compact('orders', 'start', 'end'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-pengiriman.pdf');
    }
}
