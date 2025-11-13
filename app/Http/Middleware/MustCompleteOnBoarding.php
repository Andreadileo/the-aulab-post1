<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MustCompleteOnboarding
{
    public function handle(Request $request, Closure $next)
    {
        // se l'utente non è loggato, non tocca a noi
        if (!auth()->check()) {
            return $next($request);
        }

        // se l'onboarding è già completo, prosegui
        if (auth()->user()->onboarded_at) {
            return $next($request);
        }

        // lascia passare solo le rotte di onboarding e logout
        if ($request->routeIs('onboarding.*') || $request->routeIs('logout')) {
            return $next($request);
        }

        // (facoltativo) consenti anche verifica email/password reset, ecc.
        if ($request->routeIs('verification.*') || $request->routeIs('password.*')) {
            return $next($request);
        }

        // blocca tutto il resto
        return redirect()->route('onboarding.show');
    }
}