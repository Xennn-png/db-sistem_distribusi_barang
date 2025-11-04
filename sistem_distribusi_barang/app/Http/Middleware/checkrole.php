<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Ambil user yang sedang login
        $user = Auth::user();

        // Cek apakah role sesuai
        if ($user->role !== $role) {
            abort(403, 'Akses ditolak.');
        }

        // Jika lolos semua, lanjut ke request berikutnya
        return $next($request);
    }
}
