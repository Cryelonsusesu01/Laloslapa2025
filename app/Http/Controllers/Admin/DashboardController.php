<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Payment;
use App\Models\Seller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Quick Stats
        $stats = [
            'total_orders' => Order::count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
            'total_products' => Product::where('is_active', true)->count(),
            'total_users' => User::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_sellers' => Seller::where('verified', true)->count(),
        ];

        // Sales Chart Data (Last 30 days)
        $salesData = $this->getSalesChartData();

        // Recent Orders
        $recentOrders = Order::with(['user', 'payment'])
            ->latest()
            ->limit(10)
            ->get();

        // Top Products
        $topProducts = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->limit(5)
            ->get();

        // Top Sellers
        $topSellers = Seller::with('user')
            ->withCount('products')
            ->orderBy('total_sales', 'desc')
            ->limit(5)
            ->get();

        // Notification Summary
        $notifications = [
            'pending_reviews' => \App\Models\Review::where('status', 'pending')->count(),
            'refund_requests' => \App\Models\Refund::where('status', 'requested')->count(),
            'pending_payouts' => \App\Models\Payout::where('status', 'pending')->count(),
            'support_tickets' => \App\Models\Ticket::where('status', 'open')->count(),
        ];

        return view('admin.dashboard.index', compact(
            'stats',
            'salesData',
            'recentOrders',
            'topProducts',
            'topSellers',
            'notifications'
        ));
    }

    private function getSalesChartData()
    {
        $sales = [];
        $dates = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $total = Payment::where('status', 'paid')
                ->whereDate('paid_at', $date)
                ->sum('amount');

            $sales[] = $total;
            $dates[] = Carbon::parse($date)->format('M d');
        }

        return [
            'sales' => $sales,
            'dates' => $dates
        ];
    }

    public function getChartData(Request $request)
    {
        $period = $request->get('period', '30days');

        switch ($period) {
            case '7days':
                $days = 7;
                break;
            case '90days':
                $days = 90;
                break;
            default:
                $days = 30;
        }

        $sales = [];
        $orders = [];
        $dates = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');

            $sales[] = Payment::where('status', 'paid')
                ->whereDate('paid_at', $date)
                ->sum('amount');

            $orders[] = Order::whereDate('created_at', $date)->count();
            $dates[] = Carbon::parse($date)->format('M d');
        }

        return response()->json([
            'sales' => $sales,
            'orders' => $orders,
            'dates' => $dates
        ]);
    }
}
