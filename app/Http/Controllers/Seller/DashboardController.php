<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Notification;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $seller = auth()->user()->seller;

        // Basic stats
        $stats = [
            'total_products' => Product::where('seller_id', $seller->id)->count(),
            'total_orders' => Order::where('seller_id', $seller->id)->count(),
            'today_orders' => Order::where('seller_id', $seller->id)->whereDate('created_at', today())->count(),
            'pending_orders' => Order::where('seller_id', $seller->id)->where('status', 'pending')->count(),
            'total_sales' => Order::where('seller_id', $seller->id)->where('status', 'completed')->sum('total_amount'),
            'total_earnings' => Order::where('seller_id', $seller->id)->where('status', 'completed')->sum('total_amount'),
            'available_balance' => $seller->available_balance ?? 0,
        ];

        // Store rating and reviews
        $reviews = Review::whereHas('order', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->get();

        $stats['total_reviews'] = $reviews->count();
        $stats['pending_reviews'] = $reviews->where('status', 'pending')->count();
        $stats['store_rating'] = $reviews->avg('rating') ?? 0;

        // Rating breakdown
        $stats['rating_breakdown'] = [
            1 => $reviews->where('rating', 1)->count(),
            2 => $reviews->where('rating', 2)->count(),
            3 => $reviews->where('rating', 3)->count(),
            4 => $reviews->where('rating', 4)->count(),
            5 => $reviews->where('rating', 5)->count(),
        ];

        // Conversion rate and visitors (placeholder values since visitor tracking is not implemented)
        $stats['total_visitors'] = 0; // Placeholder - visitor tracking not implemented
        $stats['conversion_rate'] = $stats['total_visitors'] > 0 ? ($stats['total_orders'] / $stats['total_visitors']) * 100 : 0;

        // Average order value (last 30 days)
        $last30DaysOrders = Order::where('seller_id', $seller->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->where('status', 'completed');
        $stats['average_order_value'] = $last30DaysOrders->count() > 0 ? $last30DaysOrders->avg('total_amount') : 0;

        // Return rate and return orders (refunds or cancelled orders)
        $totalCompletedOrders = Order::where('seller_id', $seller->id)->where('status', 'completed')->count();
        $returnOrders = Order::where('seller_id', $seller->id)->whereIn('status', ['refunded', 'cancelled'])->count();
        $stats['return_orders'] = $returnOrders;
        $stats['return_rate'] = $totalCompletedOrders > 0 ? ($returnOrders / $totalCompletedOrders) * 100 : 0;

        // Average shipping time (days between order and shipment)
        $shipments = Shipment::whereHas('order', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->get();
        $totalShippingDays = 0;
        $shipmentCount = $shipments->count();
        foreach ($shipments as $shipment) {
            $orderDate = $shipment->order->created_at;
            $shippingDate = $shipment->created_at;
            $totalShippingDays += $orderDate->diffInDays($shippingDate);
        }
        $stats['avg_shipping_time'] = $shipmentCount > 0 ? round($totalShippingDays / $shipmentCount, 1) : 0;

        // Recent orders
        $recentOrders = Order::with('user')
            ->where('seller_id', $seller->id)
            ->latest()
            ->take(5)
            ->get();

        // Monthly sales data for chart
        $monthlySales = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('seller_id', $seller->id)
            ->where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Fill missing months with 0
        for ($i = 1; $i <= 12; $i++) {
            if (!isset($monthlySales[$i])) {
                $monthlySales[$i] = 0;
            }
        }
        ksort($monthlySales);

        // Prepare sales data for chart
        $salesData = [
            'dates' => [],
            'sales' => []
        ];
        for ($i = 1; $i <= 12; $i++) {
            $salesData['dates'][] = date('M', mktime(0, 0, 0, $i, 1));
            $salesData['sales'][] = $monthlySales[$i];
        }

        // Top products
        $topProducts = Product::select('products.id', 'products.name', 'products.base_price', 'products.images', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.seller_id', $seller->id)
            ->where('orders.status', 'completed')
            ->groupBy('products.id', 'products.name', 'products.base_price', 'products.images')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        // Recent notifications
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard.index', compact(
            'stats',
            'recentOrders',
            'monthlySales',
            'topProducts',
            'notifications',
            'salesData'
        ));
    }

    public function getStats()
    {
        $seller = auth()->user()->seller;

        $stats = [
            'today_orders' => Order::where('seller_id', $seller->id)->whereDate('created_at', today())->count(),
            'total_earnings' => Order::where('seller_id', $seller->id)->where('status', 'completed')->sum('total_amount'),
            'pending_orders' => Order::where('seller_id', $seller->id)->where('status', 'pending')->count(),
            'total_products' => Product::where('seller_id', $seller->id)->count(),
        ];

        return response()->json($stats);
    }
}
