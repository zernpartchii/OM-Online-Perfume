<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => 'Please sign in to continue.', 'auth_required' => true], 401);
        }

        // Remember where the visitor was heading so they return there after signing in.
        return redirect()->guest(route('login'))->with('info', 'Please sign in or create an account to continue.');
    }
}
