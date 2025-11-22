<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        // Build query
        $query = $seller->orders()
            ->with(['user', 'items', 'payment', 'shipment', 'commission'])
            ->latest();

        // Apply filters
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_no', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Export functionality
        if ($request->has('export')) {
            return $this->exportOrders($query->get());
        }

        $orders = $query->paginate(20);

        // Get statistics
        $stats = $this->getOrderStats($seller);

        return view('seller.orders.index', compact('orders', 'stats'));
    }

    public function pending()
    {
        $seller = auth()->user()->seller;

        $orders = $seller->orders()
            ->with(['user', 'items', 'payment'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        $stats = $this->getOrderStats($seller);

        return view('seller.orders.pending', compact('orders', 'stats'));
    }

    public function processing()
    {
        $seller = auth()->user()->seller;

        $orders = $seller->orders()
            ->with(['user', 'items', 'payment'])
            ->where('status', 'processing')
            ->latest()
            ->paginate(20);

        return view('seller.orders.processing', compact('orders'));
    }

    public function completed()
    {
        $seller = auth()->user()->seller;

        $orders = $seller->orders()
            ->with(['user', 'items', 'payment'])
            ->where('status', 'completed')
            ->latest()
            ->paginate(20);

        return view('seller.orders.completed', compact('orders'));
    }

    public function cancelled()
    {
        $seller = auth()->user()->seller;

        $orders = $seller->orders()
            ->with(['user', 'items', 'payment'])
            ->where('status', 'cancelled')
            ->latest()
            ->paginate(20);

        return view('seller.orders.cancelled', compact('orders'));
    }

    public function show(Order $order)
    {
        // Verify the order belongs to the seller
        if ($order->seller_id !== auth()->user()->seller->id) {
            abort(403, 'Unauthorized access to this order.');
        }

        $order->load([
            'user',
            'items.product',
            'items.variant',
            'payment',
            'shipment.courier',
            'commission',
            'refunds'
        ]);

        return view('seller.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        // Verify the order belongs to the seller
        if ($order->seller_id !== auth()->user()->seller->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this order.'
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string|max:100'
        ]);

        try {
            DB::beginTransaction();

            $oldStatus = $order->status;
            $newStatus = $request->status;

            // Update order status
            $order->update([
                'status' => $newStatus,
                'confirmed_at' => $newStatus === 'confirmed' ? now() : $order->confirmed_at,
                'completed_at' => $newStatus === 'delivered' ? now() : $order->completed_at,
                'cancelled_at' => $newStatus === 'cancelled' ? now() : $order->cancelled_at,
            ]);

            // Handle shipment creation for shipped status
            if ($newStatus === 'shipped' && $request->tracking_number) {
                $shipment = Shipment::updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'courier_id' => 1, // Default courier, you might want to make this configurable
                        'tracking_no' => $request->tracking_number,
                        'status' => 'shipped',
                        'shipped_at' => now(),
                        'shipment_details' => [
                            'weight' => $order->items->sum(function($item) {
                                return $item->product->weight * $item->quantity;
                            }),
                            'service' => 'Regular'
                        ]
                    ]
                );
            }

            // TODO: Send notification to customer about status update

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:status,cancel',
            'orders' => 'required|array',
            'orders.*' => 'exists:orders,id',
            'status' => 'required_if:action,status'
        ]);

        $seller = auth()->user()->seller;
        $orderIds = $request->orders;

        try {
            DB::beginTransaction();

            $orders = $seller->orders()->whereIn('id', $orderIds)->get();

            foreach ($orders as $order) {
                switch ($request->action) {
                    case 'status':
                        if ($this->canUpdateStatus($order->status, $request->status)) {
                            $order->update(['status' => $request->status]);
                        }
                        break;

                    case 'cancel':
                        if (in_array($order->status, ['pending', 'confirmed'])) {
                            $order->update([
                                'status' => 'cancelled',
                                'cancelled_at' => now()
                            ]);
                        }
                        break;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Bulk action completed successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to perform bulk action: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getOrderStats($seller)
    {
        $thirtyDaysAgo = now()->subDays(30);

        return [
            'total_orders' => $seller->orders()->count(),
            'pending_orders' => $seller->orders()->where('status', 'pending')->count(),
            'total_revenue' => $seller->orders()->where('status', 'completed')->sum('total_amount'),
            'avg_processing_time' => $seller->orders()
                ->where('status', 'completed')
                ->whereNotNull('completed_at')
                ->whereNotNull('confirmed_at')
                ->avg(DB::raw('DATEDIFF(completed_at, confirmed_at)')) ?? 3,
        ];
    }

    private function canUpdateStatus($currentStatus, $newStatus)
    {
        $allowedTransitions = [
            'pending' => ['confirmed', 'processing', 'cancelled'],
            'confirmed' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
        ];

        return in_array($newStatus, $allowedTransitions[$currentStatus] ?? []);
    }

    private function exportOrders($orders)
    {
        $fileName = 'orders-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, [
                'Order Number',
                'Customer Name',
                'Customer Email',
                'Total Amount',
                'Status',
                'Payment Status',
                'Order Date',
                'Items Count'
            ]);

            // Add data rows
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_no,
                    $order->user->name,
                    $order->user->email,
                    $order->total_amount,
                    ucfirst($order->status),
                    $order->payment ? ucfirst($order->payment->status) : 'No Payment',
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->items->count()
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
