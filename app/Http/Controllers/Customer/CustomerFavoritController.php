<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Favorit;

class CustomerFavoritController extends Controller
{
    public function index()
    {
        $favorits = Favorit::with(['productAdmin', 'productSupplier'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.favorit.index', compact('favorits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'product_type' => 'required|in:admin,supplier',
        ]);

        Favorit::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'product_type' => $request->product_type,
        ]);

        return back()->with('success', 'Produk ditambahkan ke favorit.');
    }


    public function destroy(Favorit $favorit)
    {
        $favorit->delete();
        return back()->with('success', 'Produk dihapus dari favorit.');
    }
}
