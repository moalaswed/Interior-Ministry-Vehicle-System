<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRoleForUserPanel
{
    /**
     * Restrict user panel to User role only.
     * Must run after Authenticate middleware (user is already logged in).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'User') {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
