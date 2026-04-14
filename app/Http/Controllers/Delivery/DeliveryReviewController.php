<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\UlasanDelivery;
use Illuminate\Support\Facades\Auth;

class DeliveryReviewController extends Controller
{
    public function index()
    {
        $deliveryId = Auth::id();

        // ambil semua ulasan dari pesanan yang diantar oleh kurir login
        $reviews = UlasanDelivery::with(['user', 'order'])
            ->where('delivery_id', $deliveryId)
            ->latest()
            ->get();

        return view('delivery.reviews.index', compact('reviews'));
    }
}
