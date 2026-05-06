<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response

    public function handle($request, \Closure $next)
    {
        // Check if the logged-in user's role is exactly 'admin'
        // Use Auth:: instead of auth()->
        if (auth::check() && auth::user()->role === 'admin') {
            return $next($request);
        }

        // Otherwise, boot them back to the user dashboard
        return redirect('/dashboard')->with('error', 'You do not have admin access.');
    }
}
