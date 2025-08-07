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
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login'); // jika belum login
        }

        // Jika user tidak memiliki role yang diizinkan
        if (!in_array(Auth::user()->role, $roles)) {
            return redirect('/'); // kembalikan ke landing page
        }

        return $next($request);
    }
}
