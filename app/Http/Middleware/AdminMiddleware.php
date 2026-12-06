<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        if (Auth::check() && Auth::user()->role === 'user') {
            return redirect()->route('users/index')->with('fail', 'Unauthorized access.');
        }

        return redirect('/login')->with('fail', 'You must be logged in to access this page.');
    }
}
