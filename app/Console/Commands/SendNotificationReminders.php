<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;

class SendNotificationReminders extends Command
{
    protected $signature = 'notifications:send-reminders';
    protected $description = 'Send reminder notifications for various events';

    public function handle()
    {
        $this->info('Sending notification reminders...');

        $notificationService = app(NotificationService::class);

        // Payment reminders for pending orders
        $pendingPaymentOrders = Order::where('status', 'pending')
            ->where('created_at', '<=', now()->subHours(12))
            ->where('created_at', '>=', now()->subHours(24))
            ->get();

        foreach ($pendingPaymentOrders as $order) {
            $notificationService->sendPaymentReminder($order);
            $this->info("Sent payment reminder for order #{$order->order_no}");
        }

        // Review reminders for completed orders (3 days after completion)
        $reviewableOrders = Order::where('status', 'completed')
            ->where('completed_at', '<=', now()->subDays(3))
            ->where('completed_at', '>=', now()->subDays(4))
            ->whereDoesntHave('reviews')
            ->get();

        foreach ($reviewableOrders as $order) {
            $notificationService->sendReviewReminder($order);
            $this->info("Sent review reminder for order #{$order->order_no}");
        }

        // Shipping status updates
        $shippedOrders = Order::where('status', 'shipped')
            ->where('created_at', '<=', now()->subDays(2))
            ->get();

        foreach ($shippedOrders as $order) {
            $notificationService->sendShippingUpdate($order);
            $this->info("Sent shipping update for order #{$order->order_no}");
        }

        $this->info('Notification reminders sent successfully.');

        return Command::SUCCESS;
    }
}
