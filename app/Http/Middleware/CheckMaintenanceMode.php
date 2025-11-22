<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SystemSetting;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if maintenance mode is enabled
        $maintenanceMode = SystemSetting::getValue('maintenance.mode', false);

        if ($maintenanceMode && !$this->shouldBypassMaintenance($request)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => SystemSetting::getValue('maintenance.message', 'Website is under maintenance. Please check back later.'),
                    'retry_after' => 3600 // 1 hour
                ], 503);
            }

            return response()->view('maintenance', [
                'message' => SystemSetting::getValue('maintenance.message', 'Website is under maintenance. Please check back later.')
            ], 503);
        }

        return $next($request);
    }

    /**
     * Determine if the request should bypass maintenance mode.
     */
    private function shouldBypassMaintenance(Request $request): bool
    {
        // Allow access to these routes during maintenance
        $allowedRoutes = [
            'login',
            'logout',
            'admin.*',
            'seller.*',
            'maintenance-bypass', // Secret bypass route
        ];

        if ($request->routeIs($allowedRoutes)) {
            return true;
        }

        // Allow admins to access the site during maintenance
        if ($request->user() && $request->user()->isAdmin()) {
            return true;
        }

        // Allow bypass via secret token
        $bypassToken = $request->get('maintenance_bypass');
        $validToken = SystemSetting::getValue('maintenance.bypass_token');

        if ($bypassToken && $validToken && hash_equals($validToken, $bypassToken)) {
            return true;
        }

        // Allow specific IP addresses during maintenance
        $allowedIPs = explode(',', SystemSetting::getValue('maintenance.allowed_ips', ''));
        if (in_array($request->ip(), $allowedIPs)) {
            return true;
        }

        return false;
    }
}
