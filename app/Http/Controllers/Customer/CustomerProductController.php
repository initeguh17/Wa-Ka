<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SupplierProduct;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $kategori = $request->kategori;

        // ===================== PRODUK ADMIN =====================
        $adminProducts = Product::when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            })
            ->when($kategori, function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            })
            ->where('stok', '>', 0)
            ->select('id', 'nama', 'slug', 'gambar', 'kategori', 'harga')
            ->with('promo') // ambil promo agar bisa ditampilkan di Blade
            ->get()
            ->map(function ($item) {
                $item->tipe = 'admin';
                return $item;
            });

        // ===================== PRODUK SUPPLIER =====================
        $supplierProducts = SupplierProduct::when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            })
            ->when($kategori, function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            })
            ->where('status', 'disetujui')
            ->where('stok', '>', 0)
            ->select('id', 'nama', 'gambar', 'kategori', 'harga_jual as harga')
            ->get()
            ->map(function ($item) {
                $item->slug = 'supplier-' . $item->id; // pseudo-slug
                $item->tipe = 'supplier';
                return $item;
            });

        // ===================== GABUNGKAN PRODUK =====================
        $allProducts = $adminProducts->concat($supplierProducts);

        // ===================== PAGINATION MANUAL =====================
        $perPage = 12;
        $currentPage = $request->get('page', 1);
        $pagedProducts = new LengthAwarePaginator(
            $allProducts->forPage($currentPage, $perPage),
            $allProducts->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // ===================== DAFTAR KATEGORI =====================
        $categories = collect()
            ->merge(Product::pluck('kategori')->unique())
            ->merge(SupplierProduct::pluck('kategori')->unique())
            ->filter()
            ->unique()
            ->sort()
            ->values();

        // ===================== RETURN VIEW =====================
        return view('customer.products.index', [
            'products' => $pagedProducts,
            'categories' => $categories,
        ]);
    }

    public function show($slug)
    {
        if (str_starts_with($slug, 'supplier-')) {
            $id = (int) str_replace('supplier-', '', $slug);
            $product = SupplierProduct::with('supplier')
                ->where('status', 'disetujui')
                ->findOrFail($id);
            $isSupplier = true;
        } else {
            $product = Product::with('promo')->where('slug', $slug)->firstOrFail();
            $isSupplier = false;
        }

        return view('customer.products.show', compact('product', 'isSupplier'));
    }
}
