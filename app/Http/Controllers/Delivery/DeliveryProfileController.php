<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DeliveryProfileController extends Controller
{
    // Tampilkan profil kurir
    public function index()
    {
        $user = Auth::user();
        return view('delivery.profile.index', compact('user'));
    }

    // Form edit profil
    public function edit()
    {
        $user = Auth::user();
        return view('delivery.profile.edit', compact('user'));
    }

    // Update data profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'alamat' => 'nullable|string|max:255',
            'telp'   => 'nullable|string|max:20',
            'password' => 'nullable|min:6|confirmed',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('delivery.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}
