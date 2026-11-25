<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Cek jika akun dinonaktifkan
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Akunmu saat ini dinonaktifkan. Silakan hubungi pengelola toko.']);
        }

        if (!in_array($user->role, $roles)) {
            return response()->view('errors.403', [
                'message' => 'Akses terbatas. Kamu tidak memiliki izin untuk membuka halaman ini.'
            ], 403);
        }

        return $next($request);
    }
}
