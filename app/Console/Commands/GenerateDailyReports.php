<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Product;
use App\Exports\SalesReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class GenerateDailyReports extends Command
{
    protected $signature = 'reports:generate-daily';
    protected $description = 'Generate daily sales and activity reports';

    public function handle()
    {
        $this->info('Generating daily reports...');

        $date = Carbon::yesterday();

        // Sales Report
        $salesData = $this->generateSalesReport($date);

        // User Activity Report
        $userData = $this->generateUserActivityReport($date);

        // Product Performance Report
        $productData = $this->generateProductPerformanceReport($date);

        // Export to Excel
        $filename = 'daily_report_' . $date->format('Y_m_d') . '.xlsx';
        Excel::store(new SalesReportExport($salesData, $userData, $productData), $filename, 'exports');

        // Send email notification to admin
        $this->sendReportEmail($filename, $date);

        $this->info('Daily reports generated successfully: ' . $filename);

        return Command::SUCCESS;
    }

    private function generateSalesReport($date)
    {
        return [
            'date' => $date->format('Y-m-d'),
            'total_orders' => Order::whereDate('created_at', $date)->count(),
            'completed_orders' => Order::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->count(),
            'total_revenue' => Payment::whereDate('paid_at', $date)
                ->where('status', 'paid')
                ->sum('amount'),
            'average_order_value' => Order::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->avg('total_amount'),
            'refund_amount' => \App\Models\Refund::whereDate('processed_at', $date)
                ->where('status', 'processed')
                ->sum('amount')
        ];
    }

    private function generateUserActivityReport($date)
    {
        return [
            'new_users' => User::whereDate('created_at', $date)->count(),
            'new_sellers' => \App\Models\Seller::whereDate('created_at', $date)->count(),
            'active_users' => User::whereHas('orders', function($query) use ($date) {
                $query->whereDate('created_at', $date);
            })->count()
        ];
    }

    private function generateProductPerformanceReport($date)
    {
        $topProducts = Product::withCount(['orderItems as daily_sales' => function($query) use ($date) {
            $query->whereHas('order', function($q) use ($date) {
                $q->whereDate('created_at', $date);
            });
        }])
        ->orderBy('daily_sales', 'desc')
        ->limit(10)
        ->get();

        return $topProducts;
    }

    private function sendReportEmail($filename, $date)
    {
        // Implementation for sending email with report attachment
        // This would use Laravel's Mail functionality
    }
}
