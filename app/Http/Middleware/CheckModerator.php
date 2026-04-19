<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModerator
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isModerator()) {
            return response()->json([
                'error' => 'Accès réservé aux modérateurs.'
            ], 403);
        }

        return $next($request);
    }
}