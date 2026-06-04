<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockWebRoutes
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (!$request->is('api/*')) {
            return response()->json([
                'message' => 'Web routes are disabled. Use API endpoints only.'
            ]);
        }

        return $next($request);
    }
}
