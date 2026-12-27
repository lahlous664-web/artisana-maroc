<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureVendeur
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour continuer.');
        }

        if (!$user->isVendeur()) {
            return redirect()->route('client.account')->with('error', 'Cet espace est réservé aux vendeurs.');
        }

        return $next($request);
    }
}