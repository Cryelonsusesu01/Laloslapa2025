<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{
    OrderApiController,
    ProductApiController,
    PaymentApiController,
    NotificationApiController,
    ReportApiController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API Routes
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);
Route::get('/categories', [ProductApiController::class, 'categories']);

// API Version 1 with Authentication
Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {

    // Order API Routes
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderApiController::class, 'index']);
        Route::post('/', [OrderApiController::class, 'store']);
        Route::get('/{order}', [OrderApiController::class, 'show']);
        Route::put('/{order}/status', [OrderApiController::class, 'updateStatus']);
        Route::post('/{order}/cancel', [OrderApiController::class, 'cancel']);
    });

    // Product API Routes
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductApiController::class, 'index']);
        Route::post('/', [ProductApiController::class, 'store'])->middleware('seller');
        Route::get('/{product}', [ProductApiController::class, 'show']);
        Route::put('/{product}', [ProductApiController::class, 'update'])->middleware('seller');
        Route::delete('/{product}', [ProductApiController::class, 'destroy'])->middleware('seller');
        Route::post('/{product}/reviews', [ProductApiController::class, 'storeReview']);
    });

    // Payment API Routes
    Route::prefix('payments')->group(function () {
        Route::post('/initiate', [PaymentApiController::class, 'initiate']);
        Route::post('/callback/{provider}', [PaymentApiController::class, 'callback']);
        Route::get('/{payment}', [PaymentApiController::class, 'show']);
        Route::post('/{payment}/cancel', [PaymentApiController::class, 'cancel']);
    });

    // Notification API Routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationApiController::class, 'index']);
        Route::post('/mark-read', [NotificationApiController::class, 'markAsRead']);
        Route::post('/mark-all-read', [NotificationApiController::class, 'markAllAsRead']);
        Route::get('/unread-count', [NotificationApiController::class, 'unreadCount']);
    });

    // Report API Routes
    Route::prefix('reports')->group(function () {
        Route::get('/sales', [ReportApiController::class, 'sales'])->middleware('admin');
        Route::get('/products', [ReportApiController::class, 'products'])->middleware('admin');
        Route::get('/sellers', [ReportApiController::class, 'sellers'])->middleware('admin');
        Route::get('/dashboard-stats', [ReportApiController::class, 'dashboardStats'])->middleware('admin');
    });

    // Admin Only API Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/users', [\App\Http\Controllers\Api\V1\Admin\UserApiController::class, 'index']);
        Route::get('/admin/orders/stats', [\App\Http\Controllers\Api\V1\Admin\OrderApiController::class, 'stats']);
        Route::get('/admin/finance/overview', [\App\Http\Controllers\Api\V1\Admin\FinanceApiController::class, 'overview']);
    });
});

// Webhook Routes (No Authentication)
Route::prefix('webhooks')->group(function () {
    Route::post('/payment/midtrans', [PaymentApiController::class, 'midtransWebhook']);
    Route::post('/payment/stripe', [PaymentApiController::class, 'stripeWebhook']);
    Route::post('/shipping/rajaongkir', [\App\Http\Controllers\Api\V1\ShippingApiController::class, 'rajaongkirCallback']);
});

// Public Utility Routes
Route::get('/shipping/cost', [\App\Http\Controllers\Api\V1\ShippingApiController::class, 'calculateCost']);
Route::get('/provinces', [\App\Http\Controllers\Api\V1\LocationApiController::class, 'provinces']);
Route::get('/cities/{provinceId}', [\App\Http\Controllers\Api\V1\LocationApiController::class, 'cities']);
