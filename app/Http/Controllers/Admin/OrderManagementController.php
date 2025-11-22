<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Refund;
use App\Models\Payment;
use App\Models\Shipment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'seller.user', 'payment', 'shipment']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_no', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(20);

        // Calculate stats
        $stats = [
            'total_orders' => Order::count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'monthly_orders' => Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
        ];

        // Get sellers for filter
        $sellers = \App\Models\Seller::all();

        return view('admin.orders.index', compact('orders', 'stats', 'sellers'));
    }

    public function pending()
    {
        $orders = Order::with(['user', 'seller.user', 'payment'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        // Calculate stats
        $stats = [
            'total_orders' => Order::count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'monthly_orders' => Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'pending_payment' => \App\Models\Payment::where('status', 'pending')->count(),
        ];

        return view('admin.orders.pending', compact('orders', 'stats'));
    }

    public function cancelled()
    {
        $orders = Order::with(['user', 'seller.user'])
            ->where('status', 'cancelled')
            ->latest()
            ->paginate(20);

        return view('admin.orders.cancelled', compact('orders'));
    }

    public function completed()
    {
        $orders = Order::with(['user', 'seller.user'])
            ->where('status', 'completed')
            ->latest()
            ->paginate(20);

        // Calculate stats
        $stats = [
            'total_orders' => Order::count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'monthly_orders' => Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'pending_payment' => \App\Models\Payment::where('status', 'pending')->count(),
        ];

        return view('admin.orders.completed', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $order->load([
            'user',
            'seller.user',
            'items.product',
            'items.variant',
            'payment',
            'shipment.courier',
            'refunds'
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        DB::transaction(function () use ($order, $request) {
            $oldStatus = $order->status;
            $newStatus = $request->status;

            $order->update(['status' => $newStatus]);

            // Update timestamps based on status
            switch ($newStatus) {
                case 'confirmed':
                    $order->update(['confirmed_at' => now()]);
                    break;
                case 'completed':
                    $order->update(['completed_at' => now()]);
                    break;
                case 'cancelled':
                    $order->update(['cancelled_at' => now()]);

                    // Restore product stock
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->increaseStock($item->quantity);
                        }
                        if ($item->variant) {
                            $item->variant->increaseStock($item->quantity);
                        }
                    }
                    break;
            }

            // Log the status change
            activity()
                ->performedOn($order)
                ->withProperties([
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus
                ])
                ->log('order_status_updated');
        });

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully.'
        ]);
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:initiated,pending,paid,failed,cancelled,refunded'
        ]);

        if ($order->payment) {
            $order->payment->update(['status' => $request->status]);

            if ($request->status === 'paid') {
                $order->payment->update(['paid_at' => now()]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated successfully.'
        ]);
    }

    public function refunds()
    {
        $refunds = Refund::with(['order.user', 'payment'])
            ->latest()
            ->paginate(20);

        return view('admin.orders.refunds', compact('refunds'));
    }

    public function showRefund(Refund $refund)
    {
        $refund->load(['order.user', 'order.items.product', 'payment']);

        return view('admin.orders.refund-show', compact('refund'));
    }

    public function approveRefund(Request $request, Refund $refund)
    {
        $request->validate([
            'admin_notes' => 'nullable|string'
        ]);

        $refund->approve($request->admin_notes);

        // Send notification to user
        // Notification::send($refund->order->user, new RefundApproved($refund));

        return redirect()->back()
            ->with('success', 'Refund approved successfully.');
    }

    public function rejectRefund(Request $request, Refund $refund)
    {
        $request->validate([
            'admin_notes' => 'required|string'
        ]);

        $refund->reject($request->admin_notes);

        // Send notification to user
        // Notification::send($refund->order->user, new RefundRejected($refund));

        return redirect()->back()
            ->with('success', 'Refund rejected successfully.');
    }

    public function processRefund(Refund $refund)
    {
        if (!$refund->canBeProcessed()) {
            return redirect()->back()
                ->with('error', 'Refund cannot be processed.');
        }

        DB::transaction(function () use ($refund) {
            // Process refund through payment gateway
            $paymentService = app(\App\Services\PaymentService::class);
            $result = $paymentService->processRefund($refund);

            if ($result['success']) {
                $refund->process();

                // Update order status if full refund
                if ($refund->amount >= $refund->order->total_amount) {
                    $refund->order->update(['status' => 'refunded']);
                }
            } else {
                throw new \Exception($result['message']);
            }
        });

        return redirect()->back()
            ->with('success', 'Refund processed successfully.');
    }
}
