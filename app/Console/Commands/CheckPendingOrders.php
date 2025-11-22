<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;

class CheckPendingOrders extends Command
{
    protected $signature = 'orders:check-pending';
    protected $description = 'Check and update status of pending orders';

    public function handle()
    {
        $this->info('Checking pending orders...');

        // Cancel unpaid orders after 24 hours
        $expiredOrders = Order::where('status', 'pending')
            ->where('created_at', '<=', now()->subHours(24))
            ->get();

        $cancelledCount = 0;

        foreach ($expiredOrders as $order) {
            DB::transaction(function () use ($order, &$cancelledCount) {
                $order->markAsCancelled();

                // Also expire related payment
                if ($order->payment) {
                    $order->payment->markAsExpired();
                }

                // Restore product stock
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increaseStock($item->quantity);
                    }
                    if ($item->variant) {
                        $item->variant->increaseStock($item->quantity);
                    }
                }

                $cancelledCount++;
                $this->info("Cancelled expired order #{$order->order_no}");
            });
        }

        // Auto-complete delivered orders after 3 days
        $deliveredOrders = Order::where('status', 'shipped')
            ->whereHas('shipment', function($query) {
                $query->where('status', 'delivered')
                      ->where('delivered_at', '<=', now()->subDays(3));
            })
            ->get();

        $completedCount = 0;

        foreach ($deliveredOrders as $order) {
            $order->markAsCompleted();
            $completedCount++;
            $this->info("Auto-completed order #{$order->order_no}");
        }

        $this->info("Pending orders check completed. Cancelled: {$cancelledCount}, Completed: {$completedCount}");

        return Command::SUCCESS;
    }
}
