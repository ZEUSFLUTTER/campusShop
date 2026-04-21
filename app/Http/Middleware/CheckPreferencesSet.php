<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPreferencesSet
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && 
            empty(auth()->user()->preferences) && 
            !auth()->user()->isModerator() &&
            !$request->routeIs('preferences.*') && 
            !$request->routeIs('logout') &&
            !$request->routeIs('moderation.*')) {
            
            return redirect()->route('preferences.edit');
        }

        return $next($request);
    }

}
