<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->must_change_password) {
            if (!$request->routeIs('first-login.password', 'first-login.password.update', 'logout')) {
                return redirect()->route('first-login.password');
            }
        }
        return $next($request);
    }
}
