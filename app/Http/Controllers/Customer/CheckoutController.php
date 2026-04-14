<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SupplierProduct;

class CheckoutController extends Controller
{
    /**
     * Tahap 1 — klik “Lanjutkan ke Checkout” di keranjang
     * Simpan data ke session lalu kosongkan tabel cart.
     */
    public function prepare()
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        // Simpan isi keranjang ke session sementara
        $checkoutData = [];
        foreach ($cartItems as $item) {
            $checkoutData[] = [
                'product_id' => $item->product_id,
                'product_type' => $item->product_type,
                'quantity' => $item->quantity,
            ];
        }
        session(['checkout_items' => $checkoutData]);

        // Kosongkan tabel cart
        Cart::where('user_id', $user->id)->delete();

        // Redirect ke halaman checkout
        return redirect()->route('customer.checkout.index')
            ->with('success', 'Silakan lanjutkan proses checkout.');
    }

    /**
     * Tahap 2 — Tampilkan halaman checkout
     * Data diambil dari session, bukan dari tabel cart.
     */
    public function index()
{
    $sessionItems = session('checkout_items', []);

    if (empty($sessionItems)) {
        return redirect()->route('customer.cart.index')
            ->with('error', 'Keranjang Anda kosong atau belum diproses untuk checkout.');
    }

    $cartItems = [];
    $total = 0;

    foreach ($sessionItems as $item) {
        $product = $item['product_type'] === 'admin'
            ? Product::with('promo')->find($item['product_id'])
            : SupplierProduct::find($item['product_id']);

        if ($product) {
            // Jika produk admin dan promo aktif
            $harga = $item['product_type'] === 'admin' && $product->promo && $product->promo->is_active
                ? $product->promo->harga_promo
                : ($item['product_type'] === 'admin'
                    ? $product->harga
                    : $product->harga_jual);

            $subtotal = $harga * $item['quantity'];

            $cartItems[] = (object) [
                'product' => $product,
                'product_type' => $item['product_type'],
                'quantity' => $item['quantity'],
                'harga' => $harga,
                'subtotal' => $subtotal,
                'is_promo' => $item['product_type'] === 'admin' && $product->promo && $product->promo->is_active,
            ];

            $total += $subtotal;
        }
    }

    return view('customer.checkout.index', compact('cartItems', 'total'));
}


    /**
     * Tahap 3 — Simpan pesanan ke tabel orders & order_items
     */
    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string|max:255',
            'metode_bayar' => 'required|string',
            'bukti_bayar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $sessionItems = session('checkout_items', []);

        if (empty($sessionItems)) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Checkout Anda tidak valid atau sudah diproses.');
        }

        DB::beginTransaction();
        try {
            // Hitung total
            $total = 0;
            foreach ($sessionItems as $item) {
                $product = $item['product_type'] === 'admin'
                    ? Product::find($item['product_id'])
                    : SupplierProduct::find($item['product_id']);

                if ($product) {
                    $harga = $item['product_type'] === 'admin'
                        ? $product->harga
                        : $product->harga_jual;
                    $total += $harga * $item['quantity'];
                }
            }

            // Upload bukti bayar (opsional)
            $bukti = null;
            if ($request->hasFile('bukti_bayar')) {
                $bukti = $request->file('bukti_bayar')->store('bukti_bayar');
            }

            // Simpan order utama
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'menunggu',
                'metode_bayar' => $request->metode_bayar,
                'bukti_bayar' => $bukti,
                'alamat' => $request->alamat,
            ]);

            // Simpan item per produk
            foreach ($sessionItems as $item) {
                $product = $item['product_type'] === 'admin'
                    ? Product::find($item['product_id'])
                    : SupplierProduct::find($item['product_id']);

                if ($product) {
                    $harga = $item['product_type'] === 'admin'
                        ? $product->harga
                        : $product->harga_jual;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_type' => $item['product_type'],
                        'quantity' => $item['quantity'],
                        'harga' => $harga,
                    ]);

                    // Kurangi stok
                    $product->decrement('stok', $item['quantity']);
                }
            }

            // Hapus session checkout
            session()->forget('checkout_items');

            DB::commit();
            return redirect()->route('customer.orders.index')
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
