<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Menangani permintaan yang masuk.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah role user sesuai dengan parameter di route
        // Misalnya: role:admin akan mengecek apakah $user->role == 'admin'
        if ($request->user()->role !== $role) {
            
            // Opsional: Redirect ke halaman yang sesuai jika salah kamar
            if ($request->user()->role === 'admin') {
                return redirect('/admin')->with('error', 'Anda tidak punya akses ke halaman kasir.');
            }
            
            return redirect('/kasir')->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return $next($request);
    }
}