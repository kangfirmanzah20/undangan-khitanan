<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek jika admin sudah login via session ATAU via Auth
        if (!auth()->check()) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cek jika user adalah admin
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak. Hanya administrator.');
        }

        return $next($request);
    }
}