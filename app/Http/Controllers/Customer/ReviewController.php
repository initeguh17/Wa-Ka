<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UlasanProduk;
use App\Models\UlasanDelivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * 📋 Tampilkan semua ulasan (produk & delivery)
     */
    public function index()
    {
        $ulasanProduk = UlasanProduk::where('user_id', Auth::id())->latest()->paginate(5);
        $ulasanDelivery = UlasanDelivery::where('user_id', Auth::id())->latest()->paginate(5);

        // Semua ulasan publik
        $semuaProduk = UlasanProduk::with('user')->latest()->paginate(5);
        $semuaDelivery = UlasanDelivery::with(['user', 'delivery'])->latest()->paginate(5);

        return view('customer.reviews.index', compact('ulasanProduk', 'ulasanDelivery', 'semuaProduk', 'semuaDelivery'));
    }


    /**
     * 🛍️ Formulir tambah ulasan produk
     */
    public function create($order, $product_id, $type)
    {
        $order_id = $order; // kirim ke view
        return view('customer.reviews.create', compact('order_id', 'product_id', 'type'));
    }

    /**
     * 💾 Simpan ulasan produk baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'    => 'required|integer',
            'product_type'  => 'required|in:admin,supplier',
            'order_id'      => 'nullable|integer',
            'rating'        => 'required|integer|min:1|max:5',
            'komentar'      => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = Auth::id();

        UlasanProduk::create($validated);

        return redirect()->route('customer.reviews.index')
            ->with('success', 'Ulasan produk berhasil dikirim!');
    }

    /**
     * 🚚 Formulir tambah ulasan delivery
     */
    public function deliveryReview($order)
    {
        $order = Order::findOrFail($order);
        $delivery = User::where('role', 'delivery')->first();

        return view('customer.reviews.delivery', compact('order', 'delivery'));
    }

    /**
     * 💾 Simpan ulasan delivery baru
     */
    public function storeDelivery(Request $request)
    {
        $validated = $request->validate([
            'order_id'    => 'required|integer',
            'delivery_id' => 'nullable|integer',
            'rating'      => 'required|integer|min:1|max:5',
            'komentar'    => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = Auth::id();

        UlasanDelivery::create($validated);

        return redirect()->route('customer.reviews.index', ['tab' => 'delivery'])
            ->with('success', 'Ulasan delivery berhasil dikirim!');
    }

    // ======================================================
    // 🧾 Fitur CRUD Ulasan Produk
    // ======================================================

    /**
     * ✏️ Form edit ulasan produk
     */
    public function edit($id)
    {
        $review = UlasanProduk::findOrFail($id);
        if ($review->user_id !== auth()->id()) abort(403, 'Tidak diizinkan.');

        return view('customer.reviews.edit', compact('review'));
    }

    /**
     * 🔁 Update ulasan produk
     */
    public function update(Request $request, $id)
    {
        $review = UlasanProduk::findOrFail($id);
        if ($review->user_id !== auth()->id()) abort(403, 'Tidak diizinkan.');

        $validated = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $review->update($validated);

        return redirect()->route('customer.reviews.index')
            ->with('success', 'Ulasan produk berhasil diperbarui!');
    }

    /**
     * 🗑️ Hapus ulasan produk
     */
    public function destroy($id)
    {
        $review = UlasanProduk::findOrFail($id);
        if ($review->user_id !== auth()->id()) abort(403, 'Tidak diizinkan.');

        $review->delete();

        return back()->with('success', 'Ulasan produk berhasil dihapus.');
    }

    // ======================================================
    // 🚚 Fitur CRUD Ulasan Delivery
    // ======================================================

    /**
     * ✏️ Form edit ulasan delivery
     */
    public function editDelivery($id)
    {
        $review = UlasanDelivery::findOrFail($id);
        if ($review->user_id !== auth()->id()) abort(403, 'Tidak diizinkan.');

        return view('customer.reviews.delivery_edit', compact('review'));
    }

    /**
     * 🔁 Update ulasan delivery
     */
    public function updateDelivery(Request $request, $id)
    {
        $review = UlasanDelivery::findOrFail($id);
        if ($review->user_id !== auth()->id()) abort(403, 'Tidak diizinkan.');

        $validated = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $review->update($validated);

        return redirect()->route('customer.reviews.index', ['tab' => 'delivery'])
            ->with('success', 'Ulasan delivery berhasil diperbarui!');
    }

    /**
     * 🗑️ Hapus ulasan delivery
     */
    public function destroyDelivery($id)
    {
        $review = UlasanDelivery::findOrFail($id);
        if ($review->user_id !== auth()->id()) abort(403, 'Tidak diizinkan.');

        $review->delete();

        return back()->with('success', 'Ulasan delivery berhasil dihapus.');
    }
}
