<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthClientMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifie si l'utilisateur est connecté
        if (Auth::check() && Auth::user()->role === 'user') {
            return $next($request); // autorisé
        }

        // Sinon redirige vers la page de login client
        return redirect()->route('client.login')->with('error', 'Veuillez vous connecter pour accéder à cette page.');
    }
}
