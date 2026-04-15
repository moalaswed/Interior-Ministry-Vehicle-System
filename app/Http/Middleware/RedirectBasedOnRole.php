<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply this logic to Filament panel routes
        if (!$request->is('admin/*') && !$request->is('user/*')) {
            return $next($request);
        }

        $user = auth()->user();

        if (!$user) {
            // Redirect to custom login page if accessing protected routes
            if ($request->is('/*') || $request->is('user/*')) {
                return redirect()->route('login');
            }
            return $next($request);
        }

        // Check current panel and user role
        $isAdminPanel = $request->is('admin/*');
        $isUserPanel = $request->is('user/*');
        $userRole = $user->role;

        // Admin roles: SuperAdmin, Manager -> should be in admin panel
        $adminRoles = ['SuperAdmin', 'Manager'];

        // Check if accessing manager panel
        $isManagerPanel = $request->is('manager/*');

        // If user is accessing admin panel but doesn't have admin role
        if ($isAdminPanel && !in_array($userRole, $adminRoles)) {
            return redirect('/user');
        }

        // SuperAdmin should NEVER access user/manager panel - always redirect to admin
        if (($isUserPanel || $isManagerPanel) && $userRole === 'SuperAdmin') {
            return redirect('/admin');
        }

        // Manager should access manager panel, not admin or user panel
        if ($isAdminPanel && $userRole === 'Manager') {
            return redirect('/manager');
        }
        if ($isUserPanel && $userRole === 'Manager') {
            return redirect('/manager');
        }

        // User should not access admin or manager panel
        if (($isAdminPanel || $isManagerPanel) && $userRole === 'User') {
            return redirect('/user');
        }

        return $next($request);
    }
}
