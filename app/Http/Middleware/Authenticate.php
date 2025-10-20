<?php
// app/Http/Middleware/Authenticate.php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Jika request expect JSON, return null
        if ($request->expectsJson()) {
            return null;
        }
        
        // Cek jika menggunakan session-based auth
        if (!session('admin_logged_in')) {
            return route('login');
        }
        
        return null;
    }
}