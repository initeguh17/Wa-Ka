<?php

namespace App\Http\Controllers\Admin;

use App\Models\UlasanProduk;
use Illuminate\Http\Request;
use App\Models\UlasanDelivery;
use App\Http\Controllers\Controller;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        // ===========================
        // FILTER UNTUK ULASAN PRODUK
        // ===========================
        $productReviews = UlasanProduk::with(['user', 'order'])
            ->when($request->product_name, function($q) use ($request) {
                $q->whereHas('user', function($qq) use ($request) {
                    $qq->where('nama', 'like', '%' . $request->product_name . '%');
                });
            })
            ->when($request->product_rating, function($q) use ($request) {
                $q->where('rating', $request->product_rating);
            })
            ->when($request->product_from && $request->product_to, function($q) use ($request) {
                $q->whereBetween('created_at', [$request->product_from, $request->product_to]);
            })
            ->latest()
            ->get();


        // =============================
        // FILTER UNTUK ULASAN DELIVERY
        // =============================
        $deliveryReviews = UlasanDelivery::with(['user', 'delivery', 'order'])
            ->when($request->delivery_name, function($q) use ($request) {
                $q->whereHas('user', function($qq) use ($request) {
                    $qq->where('nama', 'like', '%' . $request->delivery_name . '%');
                });
            })
            ->when($request->kurir_name, function($q) use ($request) {
                $q->whereHas('delivery', function($qq) use ($request) {
                    $qq->where('nama', 'like', '%' . $request->kurir_name . '%');
                });
            })
            ->when($request->delivery_rating, function($q) use ($request) {
                $q->where('rating', $request->delivery_rating);
            })
            ->when($request->delivery_from && $request->delivery_to, function($q) use ($request) {
                $q->whereBetween('created_at', [$request->delivery_from, $request->delivery_to]);
            })
            ->latest()
            ->get();


        return view('admin.reviews.index', compact('productReviews', 'deliveryReviews'));
    }

}
