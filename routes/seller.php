<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Seller\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [App\Http\Controllers\Seller\DashboardController::class, 'getStats'])->name('dashboard.stats');

    // Profile routes
    Route::get('/profile', [App\Http\Controllers\Seller\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Seller\ProfileController::class, 'update'])->name('profile.update');

    // Orders routes
    Route::get('/orders', [App\Http\Controllers\Seller\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/pending', [App\Http\Controllers\Seller\OrderController::class, 'pending'])->name('orders.pending');
    Route::get('/orders/processing', [App\Http\Controllers\Seller\OrderController::class, 'processing'])->name('orders.processing');
    Route::get('/orders/completed', [App\Http\Controllers\Seller\OrderController::class, 'completed'])->name('orders.completed');
    Route::get('/orders/cancelled', [App\Http\Controllers\Seller\OrderController::class, 'cancelled'])->name('orders.cancelled');
    Route::get('/orders/show/{order}', [App\Http\Controllers\Seller\OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [App\Http\Controllers\Seller\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Products routes
    Route::get('/products', [App\Http\Controllers\Seller\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [App\Http\Controllers\Seller\ProductController::class, 'show'])->name('products.show');
    Route::get('/products/create', [App\Http\Controllers\Seller\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\Seller\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\Seller\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [App\Http\Controllers\Seller\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\Seller\ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/inventory', [App\Http\Controllers\Seller\ProductController::class, 'inventory'])->name('products.inventory');
    Route::get('/products/import', [App\Http\Controllers\Seller\ProductController::class, 'import'])->name('products.import');
    Route::post('/products/import', [App\Http\Controllers\Seller\ProductController::class, 'importStore'])->name('products.import.store');
    Route::post('/products/bulk-action', [App\Http\Controllers\Seller\ProductController::class, 'bulkAction'])->name('products.bulk-action');
    Route::get('/products/reviews', [App\Http\Controllers\Seller\ProductController::class, 'reviews'])->name('products.reviews');

    // Finance routes
    Route::get('/payouts', [App\Http\Controllers\Seller\PayoutController::class, 'index'])->name('payouts.index');
    Route::get('/payouts/create', [App\Http\Controllers\Seller\PayoutController::class, 'create'])->name('payouts.create');
    Route::post('/payouts', [App\Http\Controllers\Seller\PayoutController::class, 'store'])->name('payouts.store');
    Route::get('/payouts/{payout}', [App\Http\Controllers\Seller\PayoutController::class, 'show'])->name('payouts.show');
    Route::get('/payouts/{payout}/details', [App\Http\Controllers\Seller\PayoutController::class, 'getDetails'])->name('payouts.details');
    Route::post('/payouts/{payout}/cancel', [App\Http\Controllers\Seller\PayoutController::class, 'cancel'])->name('payouts.cancel');

    // Payout Methods routes
    Route::prefix('payouts/methods')->name('payouts.methods.')->group(function () {
        Route::post('/', [App\Http\Controllers\Seller\PayoutController::class, 'storeMethod'])->name('store');
        Route::get('/{method}', [App\Http\Controllers\Seller\PayoutController::class, 'showMethod'])->name('show');
        Route::put('/{method}', [App\Http\Controllers\Seller\PayoutController::class, 'updateMethod'])->name('update');
        Route::delete('/{method}', [App\Http\Controllers\Seller\PayoutController::class, 'destroyMethod'])->name('destroy');
        Route::post('/{method}/set-default', [App\Http\Controllers\Seller\PayoutController::class, 'setDefaultMethod'])->name('set-default');
    });

    Route::get('/commissions', [App\Http\Controllers\Seller\CommissionController::class, 'index'])->name('commissions.index');




    // Notifications routes
    Route::get('/notifications', [App\Http\Controllers\Seller\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [App\Http\Controllers\Seller\NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Settings routes
    Route::get('/settings', [App\Http\Controllers\Seller\SettingsController::class, 'index'])->name('settings');
    Route::put('/settings', [App\Http\Controllers\Seller\SettingsController::class, 'update'])->name('settings.update');

    // Chat routes
    Route::get('/chats', [App\Http\Controllers\Seller\ChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{chat}', [App\Http\Controllers\Seller\ChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{chat}/message', [App\Http\Controllers\Seller\ChatController::class, 'sendMessage'])->name('chats.message');
    Route::post('/chats/{chat}/mark-read', [App\Http\Controllers\Seller\ChatController::class, 'markAsRead'])->name('chats.mark-read');
    Route::get('/chats/{chat}/messages/latest', [App\Http\Controllers\Seller\ChatController::class, 'getLatestMessages'])->name('chats.messages.latest');
});
