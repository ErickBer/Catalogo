<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSession
{
    /**
     * Maneja la petición entrante.
     */
    public function handle(Request $request, Closure $next)
    {
        // Si no hay sesión 'usuario', redirige al login
        if (!$request->session()->has('usuario')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}