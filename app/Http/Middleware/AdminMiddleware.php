<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Cek apakah user yang login adalah admin
     * Jika bukan admin, redirect ke dashboard user dengan pesan error
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan sudah login dan role-nya admin
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return $next($request);
    }
}