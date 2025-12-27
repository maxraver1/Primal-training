<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            // If coach tries to access trainee area, redirect to coach area
            if ($request->user() && $request->user()->role === 'coach') {
                return redirect()->route('coach.dashboard');
            }
            
            // If trainee tries to access coach area, redirect to trainee area
            if ($request->user() && $request->user()->role === 'trainee') {
                return redirect()->route('dashboard');
            }

            return redirect('/');
        }

        return $next($request);
    }
}
