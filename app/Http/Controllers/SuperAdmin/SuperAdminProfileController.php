<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SuperAdminProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('superadmin.profile.index', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('superadmin.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'alamat' => 'nullable|string|max:255',
            'telp' => 'nullable|string|max:20',
        ]);

        $user->update($request->only(['nama', 'email', 'alamat', 'telp']));

        return redirect()->route('superadmin.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }

    public function password()
    {
        return view('superadmin.profile.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('superadmin.profile.index')->with('success', 'Password berhasil diubah!');
    }
}

