<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureManagerRoleForManagerPanel
{
    /**
     * Restrict manager panel to Manager role only.
     * Must run after Authenticate middleware (user is already logged in).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'Manager') {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
