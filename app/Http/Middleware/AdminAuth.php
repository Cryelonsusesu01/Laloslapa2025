<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.'
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to access the admin panel.');
        }

        // Check if user is admin
        $user = Auth::user();
        if (!$user->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied. Admin privileges required.'
                ], 403);
            }

            // Log unauthorized access attempt
            activity()
                ->causedBy($user)
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url' => $request->fullUrl()
                ])
                ->log('unauthorized_admin_access_attempt');

            return redirect()->route('home')->with('error', 'Access denied. You do not have permission to access the admin panel.');
        }

        // Check if admin account is active
        if ($user->status !== 'active') {
            Auth::logout();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account has been suspended.'
                ], 403);
            }

            return redirect()->route('login')->with('error', 'Your account has been suspended. Please contact administrator.');
        }

        // Update last activity for admin
        if ($user->admin) {
            $user->admin->update(['last_login_at' => now()]);
        }

        return $next($request);
    }
}
