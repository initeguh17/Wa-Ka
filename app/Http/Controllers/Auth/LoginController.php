<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        // Tanpa guest middleware → lindungi di sini:
        if (Auth::check()) {
            return redirect()->intended($this->pathForRole(Auth::user()->role));
        }
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended($this->pathForRole(Auth::user()->role))
                   ->with('success', 'Berhasil masuk.');
        }

        return back()
            ->withInput($request->only('email','remember'))
            ->withErrors(['email' => 'Email atau password tidak sesuai.']);
    }

    public function destroy(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        return redirect()->route('auth.login')->with('success','Anda telah keluar.');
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
