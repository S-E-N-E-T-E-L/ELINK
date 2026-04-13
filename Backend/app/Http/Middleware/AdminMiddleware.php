<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // For now, only allow user with ID 1 (first admin)
        // In production, you'd check an is_admin column on users table
        if (!$request->user() || $request->user()->id !== 1) {
            abort(403, 'Unauthorized access to admin panel');
        }

        return $next($request);
    }
}
