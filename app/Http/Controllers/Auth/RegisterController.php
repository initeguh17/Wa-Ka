<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        // Jika sudah login, jangan tampilkan form register
        if (Auth::check()) {
            return redirect()->intended($this->pathForRole(Auth::user()->role));
        }
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','min:8'],
        ]);

        $user = User::create([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->pathForRole($user->role))
               ->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    private function pathForRole(string $role): string
    {
        return match (mb_strtolower(trim($role))) {
            'super admin' => route('superadmin.dashboard'),
            'admin'       => route('admin.dashboard'),
            'supplier'    => route('supplier.dashboard'),
            'delivery'    => route('delivery.dashboard'),
            default       => route('customer.dashboard'),
        };
    }
}
