<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SupplierProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminSupplierProductController extends Controller
{
    public function index()
    {
        $products = SupplierProduct::with('supplier')->latest()->get();
        return view('superadmin.supplier-produk.index', compact('products'));
    }

    public function show($id)
    {
        $product = SupplierProduct::with('supplier')->findOrFail($id);
        return view('superadmin.supplier-produk.show', compact('product'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $product = SupplierProduct::findOrFail($id);

        $product->update([
            'status' => 'disetujui',
            'harga_jual' => $request->harga_jual,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('superadmin.supplier-produk.index')->with('success', 'Produk disetujui dan harga jual telah ditetapkan.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string',
        ]);

        $product = SupplierProduct::findOrFail($id);

        $product->update([
            'status' => 'ditolak',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('superadmin.supplier-produk.index')->with('success', 'Produk telah ditolak.');
    }
}
