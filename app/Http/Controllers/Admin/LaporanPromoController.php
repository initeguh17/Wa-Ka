<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanPromoController extends Controller
{
    public function index(Request $request)
    {
        $query = Promo::with('product')
            ->orderBy('tanggal_mulai', 'desc');

        // Filter tanggal promo (tanggal_mulai)
        if ($request->from && $request->to) {
            $query->whereBetween('tanggal_mulai', [$request->from, $request->to]);
        }

        $promos = $query->get();

        return view('admin.laporan.promo', compact('promos'));
    }

    public function exportPdf(Request $request)
    {
        $query = Promo::with('product')
            ->orderBy('tanggal_mulai', 'desc');

        if ($request->from && $request->to) {
            $query->whereBetween('tanggal_mulai', [$request->from, $request->to]);
        }

        $promos = $query->get();

        $pdf = Pdf::loadView('admin.laporan.promo-pdf', [
            'promos' => $promos,
            'from'   => $request->from,
            'to'     => $request->to,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Promo.pdf');
    }
}
