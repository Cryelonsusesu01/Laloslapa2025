<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    DashboardController,
    UserManagementController,
    ProductManagementController,
    OrderManagementController,
    FinanceController,
    PromotionController,
    ShippingController,
    CmsController,
    ReportController,
    NotificationController,
    SystemController
};

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/sellers', [UserManagementController::class, 'sellers'])->name('sellers');
        Route::get('/sellers/{seller}', [UserManagementController::class, 'showSeller'])->name('sellers.show');
        Route::put('/sellers/{seller}', [UserManagementController::class, 'updateSeller'])->name('sellers.update');
        Route::post('/sellers/{seller}/verify', [UserManagementController::class, 'verifySeller'])->name('sellers.verify');
        Route::post('/sellers/{seller}/suspend', [UserManagementController::class, 'suspendSeller'])->name('sellers.suspend');
        Route::post('/sellers/{seller}/activate', [UserManagementController::class, 'activateSeller'])->name('sellers.activate');
        Route::get('/buyers', [UserManagementController::class, 'buyers'])->name('buyers');
        Route::get('/buyers/{buyer}', [UserManagementController::class, 'showBuyer'])->name('buyers.show');
        Route::post('/buyers/{buyer}/status', [UserManagementController::class, 'updateBuyerStatus'])->name('buyers.updateStatus');
        Route::post('/buyers/bulk-status', [UserManagementController::class, 'bulkUpdateBuyerStatus'])->name('buyers.bulkUpdateStatus');
        Route::get('/buyers/{buyer}/status-history', [UserManagementController::class, 'getBuyerStatusHistory'])->name('buyers.statusHistory');
        Route::get('/buyers/{buyer}/stats', [UserManagementController::class, 'getBuyerStats'])->name('buyers.stats');
        Route::get('/admins', [UserManagementController::class, 'admins'])->name('admins');
        Route::get('/export/sellers', [UserManagementController::class, 'exportSellers'])->name('export.sellers');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
        Route::post('/{user}/status', [UserManagementController::class, 'updateStatus'])->name('updateStatus');
    });

    // Product Management
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductManagementController::class, 'index'])->name('index');
        Route::get('/create', [ProductManagementController::class, 'create'])->name('create');
        Route::post('/', [ProductManagementController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductManagementController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductManagementController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductManagementController::class, 'destroy'])->name('destroy');
        Route::post('/{product}/status', [ProductManagementController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/generate-sku', [ProductManagementController::class, 'generateSku'])->name('generate-sku');
        Route::post('/upload-image', [ProductManagementController::class, 'uploadImage'])->name('upload-image');

        // Product Reviews
        Route::get('/reviews', [ProductManagementController::class, 'reviews'])->name('reviews');
        Route::get('/reviews/pending', [ProductManagementController::class, 'pendingReviews'])->name('reviews.pending');
        Route::get('/reviews/approved', [ProductManagementController::class, 'approvedReviews'])->name('reviews.approved');
        Route::post('/reviews/{review}/approve', [ProductManagementController::class, 'approveReview'])->name('reviews.approve');
        Route::post('/reviews/{review}/reject', [ProductManagementController::class, 'rejectReview'])->name('reviews.reject');
        Route::delete('/reviews/{review}', [ProductManagementController::class, 'deleteReview'])->name('reviews.delete');

        // Categories & Attributes
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [ProductManagementController::class, 'categories'])->name('index');
            Route::post('/', [ProductManagementController::class, 'storeCategory'])->name('store');
            Route::put('/{category}', [ProductManagementController::class, 'updateCategory'])->name('update');
            Route::delete('/{category}', [ProductManagementController::class, 'destroyCategory'])->name('destroy');

            // Attributes
            Route::get('/attributes', [ProductManagementController::class, 'attributes'])->name('attributes');
            Route::post('/attributes', [ProductManagementController::class, 'storeAttribute'])->name('attributes.store');
            Route::put('/attributes/{attribute}', [ProductManagementController::class, 'updateAttribute'])->name('attributes.update');
            Route::delete('/attributes/{attribute}', [ProductManagementController::class, 'destroyAttribute'])->name('attributes.destroy');
        });
    });

    // Order Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderManagementController::class, 'index'])->name('index');
        Route::get('/pending', [OrderManagementController::class, 'pending'])->name('pending');
        Route::get('/cancelled', [OrderManagementController::class, 'cancelled'])->name('cancelled');
        Route::get('/completed', [OrderManagementController::class, 'completed'])->name('completed');
        Route::get('/{order}', [OrderManagementController::class, 'show'])->name('show');
        Route::put('/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('updateStatus');
        Route::put('/{order}/payment-status', [OrderManagementController::class, 'updatePaymentStatus'])->name('updatePaymentStatus');

        // Refunds & Returns
        Route::prefix('refunds')->name('refunds.')->group(function () {
            Route::get('/', [OrderManagementController::class, 'refunds'])->name('index');
            Route::get('/{refund}', [OrderManagementController::class, 'showRefund'])->name('show');
            Route::post('/{refund}/approve', [OrderManagementController::class, 'approveRefund'])->name('approve');
            Route::post('/{refund}/reject', [OrderManagementController::class, 'rejectRefund'])->name('reject');
            Route::post('/{refund}/process', [OrderManagementController::class, 'processRefund'])->name('process');
        });
    });

    // Finance & Transactions
    Route::prefix('finance')->name('finance.')->group(function () {
        Route::get('/sales-report', [FinanceController::class, 'salesReport'])->name('sales-report');
        Route::get('/commissions', [FinanceController::class, 'commissions'])->name('commissions');
        Route::get('/payouts', [FinanceController::class, 'payouts'])->name('payouts');
        Route::post('/payouts/{payout}/process', [FinanceController::class, 'processPayout'])->name('payouts.process');
        Route::post('/payouts/{payout}/complete', [FinanceController::class, 'completePayout'])->name('payouts.complete');

        // Payment Management
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/gateways', [FinanceController::class, 'paymentGateways'])->name('gateways');
            Route::get('/methods', [FinanceController::class, 'paymentMethods'])->name('methods');
            Route::get('/history', [FinanceController::class, 'paymentHistory'])->name('history');
            Route::put('/gateways/{gateway}', [FinanceController::class, 'updateGateway'])->name('gateways.update');
            Route::post('/methods', [FinanceController::class, 'storePaymentMethod'])->name('methods.store');
            Route::put('/methods/{method}', [FinanceController::class, 'updatePaymentMethod'])->name('methods.update');
            Route::delete('/methods/{method}', [FinanceController::class, 'destroyPaymentMethod'])->name('methods.destroy');
        });

        // Invoices
        Route::get('/invoices', [FinanceController::class, 'invoices'])->name('invoices');
        Route::get('/invoices/{order}/generate', [FinanceController::class, 'generateInvoice'])->name('invoices.generate');
        Route::get('/invoices/{order}/download', [FinanceController::class, 'downloadInvoice'])->name('invoices.download');
    });

    // Shipping Management
    Route::prefix('shipping')->name('shipping.')->group(function () {
        Route::get('/couriers', [ShippingController::class, 'couriers'])->name('couriers');
        Route::get('/costs', [ShippingController::class, 'shippingCosts'])->name('costs');
        Route::get('/tracking', [ShippingController::class, 'tracking'])->name('tracking');
        Route::post('/couriers', [ShippingController::class, 'storeCourier'])->name('couriers.store');
        Route::put('/couriers/{courier}', [ShippingController::class, 'updateCourier'])->name('couriers.update');
        Route::delete('/couriers/{courier}', [ShippingController::class, 'destroyCourier'])->name('couriers.destroy');
        Route::post('/costs', [ShippingController::class, 'storeShippingCost'])->name('costs.store');
        Route::put('/costs/{shippingCost}', [ShippingController::class, 'updateShippingCost'])->name('costs.update');
        Route::put('/shipments/{shipment}/status', [ShippingController::class, 'updateShipmentStatus'])->name('shipments.updateStatus');
    });

    // Promotions & Marketing
    Route::prefix('promotions')->name('promotions.')->group(function () {
        Route::get('/banners', [PromotionController::class, 'banners'])->name('banners');
        Route::get('/vouchers', [PromotionController::class, 'vouchers'])->name('vouchers');
        Route::get('/flash-sales', [PromotionController::class, 'flashSales'])->name('flash-sales');

        Route::post('/banners', [PromotionController::class, 'storeBanner'])->name('banners.store');
        Route::put('/banners/{banner}', [PromotionController::class, 'updateBanner'])->name('banners.update');
        Route::delete('/banners/{banner}', [PromotionController::class, 'destroyBanner'])->name('banners.destroy');

        Route::post('/vouchers', [PromotionController::class, 'storeVoucher'])->name('vouchers.store');
        Route::put('/vouchers/{voucher}', [PromotionController::class, 'updateVoucher'])->name('vouchers.update');
        Route::delete('/vouchers/{voucher}', [PromotionController::class, 'destroyVoucher'])->name('vouchers.destroy');

        Route::post('/flash-sales', [PromotionController::class, 'storeFlashSale'])->name('flash-sales.store');
        Route::put('/flash-sales/{flashSale}', [PromotionController::class, 'updateFlashSale'])->name('flash-sales.update');
        Route::delete('/flash-sales/{flashSale}', [PromotionController::class, 'destroyFlashSale'])->name('flash-sales.destroy');
        Route::post('/flash-sales/{flashSale}/products', [PromotionController::class, 'addFlashSaleProduct'])->name('flash-sales.addProduct');
        Route::delete('/flash-sales/{flashSale}/products/{product}', [PromotionController::class, 'removeFlashSaleProduct'])->name('flash-sales.removeProduct');
    });

    // Customer Support
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/tickets', [\App\Http\Controllers\Admin\SupportController::class, 'tickets'])->name('tickets');
        Route::get('/tickets/{ticket}', [\App\Http\Controllers\Admin\SupportController::class, 'showTicket'])->name('tickets.show');
        Route::put('/tickets/{ticket}/status', [\App\Http\Controllers\Admin\SupportController::class, 'updateTicketStatus'])->name('tickets.updateStatus');
        Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Admin\SupportController::class, 'replyTicket'])->name('tickets.reply');
        Route::get('/chats', [\App\Http\Controllers\Admin\SupportController::class, 'chats'])->name('chats');
        Route::get('/faq-management', [\App\Http\Controllers\Admin\SupportController::class, 'faqManagement'])->name('faq-management');
    });

    // CMS Management
    Route::prefix('cms')->name('cms.')->group(function () {
        Route::get('/articles', [CmsController::class, 'articles'])->name('articles');
        Route::get('/articles/create', [CmsController::class, 'createArticle'])->name('articles.create');
        Route::post('/articles', [CmsController::class, 'storeArticle'])->name('articles.store');
        Route::get('/articles/{article}/edit', [CmsController::class, 'editArticle'])->name('articles.edit');
        Route::put('/articles/{article}', [CmsController::class, 'updateArticle'])->name('articles.update');
        Route::delete('/articles/{article}', [CmsController::class, 'destroyArticle'])->name('articles.destroy');
        Route::post('/articles/{article}/publish', [CmsController::class, 'publishArticle'])->name('articles.publish');

        Route::get('/pages', [CmsController::class, 'pages'])->name('pages');
        Route::get('/pages/{page}/edit', [CmsController::class, 'editPage'])->name('pages.edit');
        Route::put('/pages/{page}', [CmsController::class, 'updatePage'])->name('pages.update');

        Route::get('/faqs', [CmsController::class, 'faqs'])->name('faqs');
        Route::post('/faqs', [CmsController::class, 'storeFaq'])->name('faqs.store');
        Route::put('/faqs/{faq}', [CmsController::class, 'updateFaq'])->name('faqs.update');
        Route::delete('/faqs/{faq}', [CmsController::class, 'destroyFaq'])->name('faqs.destroy');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/templates', [NotificationController::class, 'templates'])->name('templates');
        Route::get('/history', [NotificationController::class, 'history'])->name('history');
        Route::get('/settings', [NotificationController::class, 'settings'])->name('settings');
        Route::get('/templates/{template}/edit', [NotificationController::class, 'editTemplate'])->name('templates.edit');
        Route::put('/templates/{template}', [NotificationController::class, 'updateTemplate'])->name('templates.update');
        Route::post('/send-notification', [NotificationController::class, 'sendNotification'])->name('send');
    });

    // Reports & Analytics
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/products', [ReportController::class, 'products'])->name('products');
        Route::get('/sellers', [ReportController::class, 'sellers'])->name('sellers');
        Route::post('/export-sales', [ReportController::class, 'exportSales'])->name('export.sales');
        Route::post('/export-products', [ReportController::class, 'exportProducts'])->name('export.products');
        Route::post('/export-sellers', [ReportController::class, 'exportSellers'])->name('export.sellers');
    });

    // System Control
    Route::prefix('system')->name('system.')->group(function () {
        Route::get('/settings', [SystemController::class, 'settings'])->name('settings');
        Route::put('/settings', [SystemController::class, 'updateSettings'])->name('settings.update');
        Route::get('/audit-logs', [SystemController::class, 'auditLogs'])->name('audit-logs');
        Route::get('/api-integrations', [SystemController::class, 'apiIntegrations'])->name('api-integrations');
        Route::put('/api-integrations/{integration}', [SystemController::class, 'updateApiIntegration'])->name('api-integrations.update');
        Route::get('/backup', [SystemController::class, 'backup'])->name('backup');
        Route::post('/backup/create', [SystemController::class, 'createBackup'])->name('backup.create');
        Route::get('/backup/download/{file}', [SystemController::class, 'downloadBackup'])->name('backup.download');
        Route::get('/security', [SystemController::class, 'security'])->name('security');
        Route::post('/security/block-user', [SystemController::class, 'blockUser'])->name('security.block-user');
        Route::post('/security/unblock-user', [SystemController::class, 'unblockUser'])->name('security.unblock-user');
        Route::get('/health', [SystemController::class, 'health'])->name('health');
    });
});
