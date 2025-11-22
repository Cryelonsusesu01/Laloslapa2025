<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use App\Exports\SalesReportExport;
use App\Exports\ProductsReportExport;
use App\Exports\SellersReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
        public function sellers(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));

        $query = Seller::with('user')
            ->withCount(['orders as total_orders' => function($query) use ($dateFrom, $dateTo) {
                $query->where('status', 'completed')
                      ->whereBetween('created_at', [$dateFrom, $dateTo]);
            }])
            ->withSum(['orders as total_sales' => function($query) use ($dateFrom, $dateTo) {
                $query->where('status', 'completed')
                      ->whereBetween('created_at', [$dateFrom, $dateTo]);
            }], 'total_amount')
            ->withCount('products')
            ->having('total_orders', '>', 0);

        $sellers = $query->orderBy('total_sales', 'desc')->paginate(50);

        return view('admin.reports.sellers', compact('sellers', 'dateFrom', 'dateTo'));
    }

    private function getSalesSummary($dateFrom, $dateTo)
    {
        return [
            'total_orders' => Order::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'completed_orders' => Order::where('status', 'completed')
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->count(),
            'total_revenue' => Order::where('status', 'completed')
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->sum('total_amount'),
            'average_order_value' => Order::where('status', 'completed')
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->avg('total_amount'),
            'new_customers' => User::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('role', 'buyer')
                ->count(),
            'refund_amount' => \App\Models\Refund::where('status', 'processed')
                ->whereBetween('processed_at', [$dateFrom, $dateTo])
                ->sum('amount')
        ];
    }

    private function getDailySalesData($dateFrom, $dateTo)
    {
        $salesData = [];
        $currentDate = Carbon::parse($dateFrom);
        $endDate = Carbon::parse($dateTo);

        while ($currentDate <= $endDate) {
            $date = $currentDate->format('Y-m-d');
            $salesData[] = [
                'date' => $date,
                'revenue' => Order::where('status', 'completed')
                    ->whereDate('created_at', $date)
                    ->sum('total_amount'),
                'orders' => Order::whereDate('created_at', $date)->count(),
                'completed_orders' => Order::where('status', 'completed')
                    ->whereDate('created_at', $date)
                    ->count()
            ];
            $currentDate->addDay();
        }

        return $salesData;
    }

    private function getTopProducts($dateFrom, $dateTo)
    {
        return Product::with('category')
            ->withCount(['orderItems as units_sold' => function($query) use ($dateFrom, $dateTo) {
                $query->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                    $q->where('status', 'completed')
                      ->whereBetween('created_at', [$dateFrom, $dateTo]);
                });
            }])
            ->withSum(['orderItems as revenue' => function($query) use ($dateFrom, $dateTo) {
                $query->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                    $q->where('status', 'completed')
                      ->whereBetween('created_at', [$dateFrom, $dateTo]);
                });
            }], 'total_price')
            ->orderBy('units_sold', 'desc')
            ->limit(10)
            ->get();
    }

    private function getSalesByCategory($dateFrom, $dateTo)
    {
        return \App\Models\Category::withCount(['products as units_sold' => function($query) use ($dateFrom, $dateTo) {
                $query->whereHas('orderItems', function($q) use ($dateFrom, $dateTo) {
                    $q->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                        $q->where('status', 'completed')
                          ->whereBetween('created_at', [$dateFrom, $dateTo]);
                    });
                });
            }])
            ->withSum(['products as revenue' => function($query) use ($dateFrom, $dateTo) {
                $query->whereHas('orderItems', function($q) use ($dateFrom, $dateTo) {
                    $q->whereHas('order', function($q) use ($dateFrom, $dateTo) {
                        $q->where('status', 'completed')
                          ->whereBetween('created_at', [$dateFrom, $dateTo]);
                    });
                });
            }], 'base_price')
            ->having('units_sold', '>', 0)
            ->orderBy('revenue', 'desc')
            ->get();
    }

    public function exportSales(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));

        return Excel::download(new SalesReportExport($dateFrom, $dateTo),
            'sales-report-' . $dateFrom . '-to-' . $dateTo . '.xlsx');
    }

    public function exportProducts(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));

        return Excel::download(new ProductsReportExport($dateFrom, $dateTo),
            'products-report-' . $dateFrom . '-to-' . $dateTo . '.xlsx');
    }

    public function exportSellers(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));

        return Excel::download(new SellersReportExport($dateFrom, $dateTo),
            'sellers-report-' . $dateFrom . '-to-' . $dateTo . '.xlsx');
    }
}
