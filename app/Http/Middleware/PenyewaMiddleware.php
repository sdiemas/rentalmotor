<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenyewaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'penyewa') {
            return $next($request);
        }

        abort(403, 'Hanya penyewa yang boleh masuk.');
    }
}
