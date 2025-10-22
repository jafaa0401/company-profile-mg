<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // GUNAKAN PROPERTY LANGSUNG
        if (!Auth::user()->is_admin) { // <- Ini yang benar
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses admin.');
        }

        return $next($request);
    }
}