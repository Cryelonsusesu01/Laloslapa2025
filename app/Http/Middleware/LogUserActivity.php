<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogUserActivity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only log activity for authenticated users
        if (Auth::check()) {
            $this->logActivity($request);
        }

        return $response;
    }

    /**
     * Log user activity.
     */
    private function logActivity(Request $request): void
    {
        $user = Auth::user();
        $routeName = $request->route()->getName();

        // Skip logging for these routes
        $excludedRoutes = [
            'admin.dashboard.chart-data',
            'notifications.mark-read',
            'ajax.*',
            'livewire.*',
        ];

        foreach ($excludedRoutes as $excluded) {
            if (strpos($routeName, $excluded) !== false) {
                return;
            }
        }

        // Determine action type based on route and method
        $action = $this->getActionType($request);

        if (!$action) {
            return;
        }

        // Get object type and ID from route parameters
        $objectType = $this->getObjectType($request);
        $objectId = $this->getObjectId($request);

        // Prepare activity data
        $activityData = [
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
        ];

        // Add request data for specific actions
        if (in_array($action, ['create', 'update', 'delete'])) {
            $activityData['request_data'] = $this->getSanitizedRequestData($request);
        }

        // Log the activity
        activity()
            ->causedBy($user)
            ->withProperties($activityData)
            ->log("{$action}_{$objectType}");

        // Create detailed audit log for important actions
        if ($this->requiresAuditLog($action, $objectType)) {
            $this->createAuditLog($user, $action, $objectType, $objectId, $request);
        }
    }

    /**
     * Determine action type based on request.
     */
    private function getActionType(Request $request): ?string
    {
        $method = $request->method();
        $routeName = $request->route()->getName();

        // Map routes to actions
        $actionMap = [
            'index' => 'view',
            'show' => 'view',
            'create' => 'create',
            'store' => 'create',
            'edit' => 'update',
            'update' => 'update',
            'destroy' => 'delete',
            'login' => 'login',
            'logout' => 'logout',
        ];

        // Extract action from route name
        foreach ($actionMap as $routeAction => $logAction) {
            if (strpos($routeName, $routeAction) !== false) {
                return $logAction;
            }
        }

        // Fallback to HTTP method
        return match($method) {
            'GET' => 'view',
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => null,
        };
    }

    /**
     * Get object type from route.
     */
    private function getObjectType(Request $request): string
    {
        $routeName = $request->route()->getName();

        // Extract object type from route name
        $segments = explode('.', $routeName);

        // Look for common object types in route
        $objectTypes = [
            'users', 'products', 'orders', 'payments', 'categories',
            'brands', 'sellers', 'reviews', 'coupons', 'banners'
        ];

        foreach ($objectTypes as $type) {
            if (in_array($type, $segments)) {
                return $type;
            }
        }

        // Fallback to first segment after admin/seller
        if (in_array('admin', $segments)) {
            $adminIndex = array_search('admin', $segments);
            return $segments[$adminIndex + 1] ?? 'unknown';
        }

        if (in_array('seller', $segments)) {
            $sellerIndex = array_search('seller', $segments);
            return $segments[$sellerIndex + 1] ?? 'unknown';
        }

        return 'system';
    }

    /**
     * Get object ID from route.
     */
    private function getObjectId(Request $request): ?int
    {
        $parameters = $request->route()->parameters();

        // Look for common ID parameters
        foreach (['id', 'user', 'product', 'order', 'payment'] as $key) {
            if (isset($parameters[$key]) && is_numeric($parameters[$key])) {
                return (int) $parameters[$key];
            }
        }

        // Check for model binding parameters
        foreach ($parameters as $parameter) {
            if (is_object($parameter) && method_exists($parameter, 'getKey')) {
                return $parameter->getKey();
            }
        }

        return null;
    }

    /**
     * Get sanitized request data (exclude sensitive fields).
     */
    private function getSanitizedRequestData(Request $request): array
    {
        $data = $request->all();

        // Remove sensitive fields
        $sensitiveFields = [
            'password',
            'password_confirmation',
            'current_password',
            'new_password',
            'token',
            'api_key',
            'secret',
            'credit_card',
            'cvv',
        ];

        foreach ($sensitiveFields as $field) {
            unset($data[$field]);
        }

        return $data;
    }

    /**
     * Determine if action requires detailed audit log.
     */
    private function requiresAuditLog(string $action, string $objectType): bool
    {
        $importantActions = ['create', 'update', 'delete'];
        $importantObjects = ['users', 'products', 'orders', 'payments', 'finance'];

        return in_array($action, $importantActions) && in_array($objectType, $importantObjects);
    }

    /**
     * Create detailed audit log entry.
     */
    private function createAuditLog($user, string $action, string $objectType, ?int $objectId, Request $request): void
    {
        \App\Models\AuditLog::create([
            'actor_id' => $user->id,
            'actor_type' => $user->role,
            'action' => $action,
            'object_type' => $objectType,
            'object_id' => $objectId,
            'old_values' => $this->getOldValues($request, $action, $objectType, $objectId),
            'new_values' => $action === 'delete' ? null : $this->getSanitizedRequestData($request),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    /**
     * Get old values for update operations.
     */
    private function getOldValues(Request $request, string $action, string $objectType, ?int $objectId): ?array
    {
        if ($action !== 'update' || !$objectId) {
            return null;
        }

        // Get the model instance to compare old values
        try {
            $modelClass = $this->getModelClass($objectType);
            if ($modelClass && class_exists($modelClass)) {
                $oldRecord = $modelClass::find($objectId);
                if ($oldRecord) {
                    return $oldRecord->toArray();
                }
            }
        } catch (\Exception $e) {
            // Silently fail if we can't get old values
        }

        return null;
    }

    /**
     * Map object type to model class.
     */
    private function getModelClass(string $objectType): ?string
    {
        $modelMap = [
            'users' => \App\Models\User::class,
            'products' => \App\Models\Product::class,
            'orders' => \App\Models\Order::class,
            'payments' => \App\Models\Payment::class,
            'categories' => \App\Models\Category::class,
            'sellers' => \App\Models\Seller::class,
            'reviews' => \App\Models\Review::class,
        ];

        return $modelMap[$objectType] ?? null;
    }
}
