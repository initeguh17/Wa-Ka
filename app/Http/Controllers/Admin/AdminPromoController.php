<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminPromoController extends Controller
{
    public function index()
    {
        $promos = Promo::with('product')->latest()->paginate(10);
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        $products = Product::where('status', 'aktif')->get();
        return view('admin.promos.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'harga_promo' => 'required|numeric|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'hari_aktif' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Promo::create($validated);

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        $products = Product::where('status', 'aktif')->get();
        return view('admin.promos.edit', compact('promo', 'products'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'harga_promo' => 'required|numeric|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'hari_aktif' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $promo->update($validated);

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil dihapus.');
    }
}
