<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip for unauthenticated users
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Check user status
        switch ($user->status) {
            case 'suspended':
                Auth::logout();

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account has been suspended. Please contact support.'
                    ], 403);
                }

                return redirect()->route('login')
                    ->with('error', 'Your account has been suspended. Please contact our support team.');

            case 'inactive':
                // Allow logout route for inactive users
                if ($request->routeIs('logout') || $request->routeIs('login')) {
                    return $next($request);
                }

                Auth::logout();

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account is inactive.'
                    ], 403);
                }

                return redirect()->route('login')
                    ->with('warning', 'Your account is inactive. Please contact administrator to reactivate.');

            case 'active':
                // Check email verification for certain routes
                if (!$user->hasVerifiedEmail() && $this->requiresEmailVerification($request)) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Please verify your email address.'
                        ], 403);
                    }

                    return redirect()->route('verification.notice')
                        ->with('warning', 'Please verify your email address to continue.');
                }
                break;
        }

        // Additional checks for specific user types
        if ($user->isSeller() && $user->seller) {
            if (!$user->seller->verified && $this->requiresSellerVerification($request)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your seller account is pending verification.'
                    ], 403);
                }

                return redirect()->route('seller.verification')
                    ->with('info', 'Your seller account is pending verification. You can still manage your products.');
            }
        }

        return $next($request);
    }

    /**
     * Determine if the request requires email verification.
     */
    private function requiresEmailVerification(Request $request): bool
    {
        // Routes that don't require email verification
        $excludedRoutes = [
            'verification.notice',
            'verification.verify',
            'verification.resend',
            'verification.send',
            'logout',
            'login',
        ];

        return !$request->routeIs($excludedRoutes);
    }

    /**
     * Determine if the request requires seller verification.
     */
    private function requiresSellerVerification(Request $request): bool
    {
        // Routes that sellers can access without verification
        $allowedRoutes = [
            'seller.verification',
            'seller.dashboard',
            'seller.products.*',
            'seller.profile',
            'logout',
        ];

        return !$request->routeIs($allowedRoutes);
    }
}
