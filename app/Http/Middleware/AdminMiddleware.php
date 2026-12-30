<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Allow only logged-in users with is_admin = 1.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Please login with your admin account to continue.');
        }

        if (!Auth::user()->is_admin) {
            return redirect()->route('home')
                ->with('error', 'Access denied! Admin privileges required.');
        }

        return $next($request);
    }
}
