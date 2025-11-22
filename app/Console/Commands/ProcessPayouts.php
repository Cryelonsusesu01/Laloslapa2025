<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Payout;
use App\Models\Commission;
use App\Services\PaymentService;
use Illuminate\Support\Facades\DB;

class ProcessPayouts extends Command
{
    protected $signature = 'payouts:process';
    protected $description = 'Process pending payouts to sellers';

    public function handle()
    {
        $this->info('Processing payouts...');

        $pendingPayouts = Payout::with('seller')
            ->where('status', 'pending')
            ->where('requested_at', '<=', now()->subHours(24)) // Process after 24 hours
            ->get();

        $processedCount = 0;
        $failedCount = 0;

        foreach ($pendingPayouts as $payout) {
            DB::transaction(function () use ($payout, &$processedCount, &$failedCount) {
                try {
                    // Mark as processing
                    $payout->markAsProcessing();

                    // Process payout via payment service
                    $paymentService = app(PaymentService::class);
                    $result = $paymentService->processPayout($payout);

                    if ($result['success']) {
                        $payout->markAsCompleted();
                        $payout->update(['notes' => 'Processed successfully. Transaction ID: ' . $result['transaction_id']]);

                        // Mark related commissions as paid
                        Commission::where('seller_id', $payout->seller_id)
                            ->where('status', 'unpaid')
                            ->update(['status' => 'paid']);

                        $processedCount++;
                        $this->info("Processed payout #{$payout->id} for {$payout->seller->shop_name}");
                    } else {
                        throw new \Exception($result['message']);
                    }

                } catch (\Exception $e) {
                    $payout->markAsFailed();
                    $payout->update(['notes' => 'Failed: ' . $e->getMessage()]);
                    $failedCount++;
                    $this->error("Failed payout #{$payout->id}: " . $e->getMessage());
                }
            });
        }

        $this->info("Payout processing completed. Success: {$processedCount}, Failed: {$failedCount}");

        return Command::SUCCESS;
    }
}
