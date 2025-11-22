<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerAuth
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
            return redirect()->route('login')->with('error', 'Please login to access seller dashboard.');
        }

        // Check if user is seller
        $user = Auth::user();
        if (!$user->isSeller()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied. Seller account required.'
                ], 403);
            }

            activity()
                ->causedBy($user)
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url' => $request->fullUrl()
                ])
                ->log('unauthorized_seller_access_attempt');

            return redirect()->route('home')->with('error', 'Access denied. Seller account required.');
        }

        // Check if seller is verified and active
        if (!$user->seller || !$user->seller->verified) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your seller account is not verified yet.'
                ], 403);
            }

            return redirect()->route('seller.verification')->with('warning', 'Your seller account is pending verification.');
        }

        if ($user->status !== 'active') {
            Auth::logout();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your seller account has been suspended.'
                ], 403);
            }

            return redirect()->route('login')->with('error', 'Your seller account has been suspended.');
        }

        return $next($request);
    }
}
