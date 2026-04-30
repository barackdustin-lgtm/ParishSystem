<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 🔐 check login first
        if (!auth()->check()) {
            abort(401, 'Unauthorized');
        }

        // 🚫 only admin allowed
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden - Admins only');
        }

        return $next($request);
    }
}