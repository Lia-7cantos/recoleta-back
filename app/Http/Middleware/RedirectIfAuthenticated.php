<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()) {
            return response()->json([
                'status' => false,
                'message' => 'Already authenticated',
                'data' => null,
            ], 403);
        }

        return $next($request);
    }
}
