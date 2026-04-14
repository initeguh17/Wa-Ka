<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\SupplierProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SupplierProductController extends Controller
{
    public function index()
    {
        $products = SupplierProduct::where('user_id', Auth::id())->latest()->get();
        return view('supplier.produk.index', compact('products'));
    }

    public function create()
    {
        return view('supplier.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'harga_awal' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:1',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'harga_awal', 'stok', 'kategori']);
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('supplier_products', 'public');
        }

        SupplierProduct::create($data);

        return redirect()->route('supplier.produk.index')->with('success', 'Produk berhasil ditambahkan dan menunggu persetujuan.');
    }

    public function edit($id)
    {
        $product = SupplierProduct::where('user_id', Auth::id())->findOrFail($id);
        return view('supplier.produk.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = SupplierProduct::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'harga_awal' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:1',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'harga_awal', 'stok', 'kategori']);
        $data['status'] = 'pending'; // Setelah update, produk kembali menunggu ACC

        if ($request->hasFile('gambar')) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('supplier_products', 'public');
        }

        $product->update($data);

        return redirect()->route('supplier.produk.index')->with('success', 'Produk berhasil diperbarui dan menunggu persetujuan.');
    }

    public function destroy($id)
    {
        $product = SupplierProduct::where('user_id', Auth::id())->findOrFail($id);

        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('supplier.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
