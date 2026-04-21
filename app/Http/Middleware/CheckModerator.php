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
            return redirect()->route('dashboard')->with('error', 'Vous n\'avez pas les droits de modération.');
        }

        return $next($request);
    }
}