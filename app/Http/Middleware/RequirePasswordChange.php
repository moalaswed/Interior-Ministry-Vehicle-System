<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePasswordChange
{
    /**
     * Handle an incoming request.
     * For any role: if user has never changed password, force change-password page.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();
        if (!$user->needsPasswordChange()) {
            return $next($request);
        }

        try {
            $panel = Filament::getCurrentPanel();
            if (!$panel) {
                return $next($request);
            }
            $panelId = $panel->getId();
            $changePasswordRoute = "filament.{$panelId}.pages.auth.change-password";
            $logoutRoute = "filament.{$panelId}.auth.logout";
        } catch (\Throwable $e) {
            return $next($request);
        }

        if ($request->routeIs($changePasswordRoute) || $request->routeIs($logoutRoute)) {
            return $next($request);
        }

        return redirect()->route($changePasswordRoute);
    }
}
