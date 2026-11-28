<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Meminta login untuk semua halaman web, kecuali endpoint login. */
class RequireAtlanLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Endpoint GET/POST /login harus dapat dibuka tanpa sesi login.
        if ($request->is('login')) {
            return $next($request);
        }

        if (Auth::check()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return redirect()->guest(route('login'));
    }
}
