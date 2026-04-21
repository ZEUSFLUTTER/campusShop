<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // Check if user is currently banned
            if ($user->banned_until && now()->lt($user->banned_until)) {
                $diff = now()->diffForHumans($user->banned_until, true);
                auth()->logout();
                return redirect()->route('login')->with('error', "Votre compte est suspendu pour encore $diff.");
            }

            // Automatically reactivate if ban expired
            if ($user->banned_until && now()->gte($user->banned_until) && !$user->is_active) {
                $user->update(['is_active' => true, 'banned_until' => null]);
            }

            if (!$user->is_active) {
                auth()->logout();
                return redirect()->route('login')->with('error', "Votre compte est désactivé. Contactez l'administration.");
            }
        }

        return $next($request);
    }
}