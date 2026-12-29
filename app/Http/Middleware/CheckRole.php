<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (!$user || !$user->hasAnyRole($roles)) {
            abort(403, 'Unauthorized access for your role.');
        }
        return $next($request);
    }
}
