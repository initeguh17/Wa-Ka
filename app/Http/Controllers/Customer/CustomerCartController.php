<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerCartController extends Controller
{
    public function index()
{
    $userId = Auth::id();

    // Ambil semua item keranjang customer dengan relasi produk admin & supplier
    $carts = Cart::with([
        'productAdmin.promo',
        'productSupplier'
    ])->where('user_id', $userId)->get();

    // Kalau keranjang kosong, tidak perlu hitung total & timer
    if ($carts->isEmpty()) {
        return view('customer.cart.index', [
            'carts'            => $carts,
            'total'            => 0,
            'remainingSeconds' => null,
        ]);
    }

    // ================== HITUNG TOTAL KERANJANG (kode asli kamu) ==================
    $total = $carts->sum(function ($item) {
        // Produk dari supplier
        if ($item->product_type === 'supplier') {
            $product = $item->productSupplier;
            if (!$product) return 0;

            // supplier punya kolom harga_jual / harga_awal
            $harga = $product->harga_jual ?? $product->harga_awal ?? 0;
            return $harga * $item->quantity;
        }

        // Produk dari admin
        $product = $item->productAdmin;
        if (!$product) return 0;

        // Gunakan harga promo jika aktif
        if ($product->promo && $product->promo->is_active) {
            $harga = $product->promo->harga_promo;
        } else {
            $harga = $product->harga ?? 0;
        }

        return $harga * $item->quantity;
    });

    // ================== LOGIKA EXPIRED 15 MENIT ==================
    // ambil item paling awal dimasukkan
    $firstItem = $carts->sortBy('created_at')->first();
    $expiredAt = $firstItem->created_at->copy()->addMinutes(15);
    $now       = now();

    // kalau sudah lewat 15 menit → hapus semua keranjang user ini
    if ($now->greaterThanOrEqualTo($expiredAt)) {
        Cart::where('user_id', $userId)->delete();

        return redirect()->route('customer.cart.index')
            ->with('error', 'Keranjang Anda telah kedaluwarsa karena lebih dari 15 menit tidak diproses.');
    }

    // hitung sisa detik untuk countdown
    $remainingSeconds = max(0, (int) $now->diffInSeconds($expiredAt));

    return view('customer.cart.index', [
        'carts'            => $carts,
        'total'            => $total,
        'remainingSeconds' => $remainingSeconds,
    ]);
}


    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'product_type' => 'required|in:admin,supplier',
        ]);

        $cart = Cart::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'product_type' => $request->product_type,
            ],
            ['quantity' => 0]
        );

        $cart->increment('quantity');

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Jumlah berhasil diperbarui.');
    }

    public function remove(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
