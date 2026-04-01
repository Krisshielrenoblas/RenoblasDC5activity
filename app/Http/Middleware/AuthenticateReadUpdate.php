<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateReadUpdate
{
    /**
     * Handle Read (index, show) and Update (edit, update) routes.
     * Only authenticated users may access these operations.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please log in to access this resource.',
                ], 401);
            }

            return redirect()->route('login')
                ->with('error', 'You must be logged in to access this page.');
        }

        return $next($request);
    }
}
