<?php

namespace App\Http\Middleware;

use App\Services\ComplianceExpiryNotifier;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class FilamentExpiryNotifications
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only process if user is authenticated
        if (!Auth::check()) {
            return $next($request);
        }

        // Check if notifications have already been sent in this session
        if (session()->has('expiry_notified')) {
            return $next($request);
        }

        // Send notifications
        $notifier = app(ComplianceExpiryNotifier::class);
        $notifier->notifyExpired(Auth::user());

        // Mark as notified for this session
        session(['expiry_notified' => true]);

        return $next($request);
    }
}

