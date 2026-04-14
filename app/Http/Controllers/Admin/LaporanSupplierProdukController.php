<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupplierProduct;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanSupplierProdukController extends Controller
{
    // 📄 Tampilkan halaman laporan
    public function index(Request $request)
    {
        $query = SupplierProduct::with(['supplier', 'approvedBy'])
                    ->orderBy('created_at', 'desc');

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

        $products = $query->get();

        return view('admin.laporan.supplier_produk', compact('products'));
    }

    // 🧾 Export PDF
    public function exportPdf(Request $request)
    {
        $query = SupplierProduct::with(['supplier', 'approvedBy'])
                    ->orderBy('created_at', 'desc');

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $products = $query->get();

        $pdf = PDF::loadView('admin.laporan.supplier_produk-pdf', compact('products'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-produk-supplier.pdf');
    }
}
