<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role !== $role) {
            // Kalau role tidak sesuai, tendang ke login
            Auth::logout();
            return redirect('/login')->withErrors([
                'email' => 'Akses ditolak. Anda tidak memiliki izin.'
            ]);
        }

        return $next($request);
    }
}
