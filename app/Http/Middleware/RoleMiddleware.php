<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Pemakaian:
     *   ->middleware('role:admin')
     *   ->middleware('role:super admin,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            // Belum login: arahkan ke halaman login
            return redirect()->guest(route('login'));
        }

        // Daftar role yang diizinkan (sudah otomatis dipisah oleh Laravel berdasarkan koma)
        $allowed = collect($roles)
            ->map(fn ($r) => Str::lower(trim($r)))
            ->filter();

        // Role user saat ini
        $userRole = Str::lower(trim((string) data_get(Auth::user(), 'role', '')));

        // Jika daftar allowed tidak kosong dan role user tidak ada di dalamnya → tolak
        if ($allowed->isNotEmpty() && ! $allowed->contains($userRole)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
