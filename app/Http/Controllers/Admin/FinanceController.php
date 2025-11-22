<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\Order;
use App\Models\ApiIntegration;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class FinanceController extends Controller
{
    public function salesReport(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));

        $query = Order::with(['user', 'seller.user', 'payment'])
            ->whereBetween('created_at', [$dateFrom, $dateTo]);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(50);

        // Summary statistics
        $summary = [
            'total_orders' => $query->count(),
            'completed_orders' => $query->where('status', 'completed')->count(),
            'total_revenue' => $query->where('status', 'completed')->sum('total_amount'),
            'average_order_value' => $query->where('status', 'completed')->avg('total_amount'),
            'refund_amount' => Refund::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('status', 'processed')
                ->sum('amount')
        ];

        return view('admin.finance.sales-report', compact('orders', 'summary', 'dateFrom', 'dateTo'));
    }

    public function commissions(Request $request)
    {
        $query = Commission::with(['order.user', 'seller.user']);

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

        $commissions = $query->latest()->paginate(50);

        $summary = [
            'total_commissions' => $commissions->sum('commission_amount'),
            'total_marketplace_fees' => $commissions->sum('marketplace_fee'),
            'unpaid_commissions' => $commissions->where('status', 'unpaid')->sum('commission_amount'),
            'paid_commissions' => $commissions->where('status', 'paid')->sum('commission_amount'),
        ];

        return view('admin.finance.commissions', compact('commissions', 'summary'));
    }

    public function payouts(Request $request)
    {
        $query = Payout::with('seller.user');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->has('date_from')) {
            $query->whereDate('requested_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('requested_at', '<=', $request->date_to);
        }

        $payouts = $query->latest()->paginate(50);

        return view('admin.finance.payouts', compact('payouts'));
    }

    public function processPayout(Payout $payout)
    {
        DB::transaction(function () use ($payout) {
            $payout->markAsProcessing();

            // Process payout logic would go here
            // This would integrate with payment gateway API

            // For now, we'll simulate successful processing
            $payout->markAsCompleted();
            $payout->update(['notes' => 'Processed manually by admin']);

            // Mark related commissions as paid
            Commission::where('seller_id', $payout->seller_id)
                ->where('status', 'unpaid')
                ->update(['status' => 'paid']);
        });

        return redirect()->back()
            ->with('success', 'Payout processed successfully.');
    }

    public function completePayout(Payout $payout)
    {
        $payout->markAsCompleted();

        return redirect()->back()
            ->with('success', 'Payout marked as completed.');
    }

    public function paymentGateways()
    {
        $gateways = ApiIntegration::paymentGateways()->get();

        return view('admin.finance.payments.gateways', compact('gateways'));
    }

    public function updateGateway(Request $request, ApiIntegration $integration)
    {
        $request->validate([
            'is_active' => 'boolean',
            'credentials' => 'nullable|array',
            'config' => 'nullable|array'
        ]);

        $integration->update([
            'is_active' => $request->is_active ?? false,
            'credentials' => $request->credentials,
            'config' => $request->config
        ]);

        return redirect()->back()
            ->with('success', 'Payment gateway updated successfully.');
    }

    public function paymentMethods()
    {
        $methods = \App\Models\PaymentMethod::all();

        return view('admin.finance.payments.methods', compact('methods'));
    }

    public function storePaymentMethod(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:payment_methods,code',
            'is_active' => 'boolean',
            'config' => 'nullable|array'
        ]);

        \App\Models\PaymentMethod::create($request->all());

        return redirect()->back()
            ->with('success', 'Payment method created successfully.');
    }

    public function updatePaymentMethod(Request $request, \App\Models\PaymentMethod $method)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
            'config' => 'nullable|array'
        ]);

        $method->update($request->all());

        return redirect()->back()
            ->with('success', 'Payment method updated successfully.');
    }

    public function destroyPaymentMethod(\App\Models\PaymentMethod $method)
    {
        $method->delete();

        return redirect()->back()
            ->with('success', 'Payment method deleted successfully.');
    }

    public function paymentHistory(Request $request)
    {
        $query = Payment::with(['order.user']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('provider_txn_id', 'like', "%{$search}%")
                  ->orWhereHas('order', function($q) use ($search) {
                      $q->where('order_no', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->has('method') && $request->method !== 'all') {
            $query->where('method', $request->method);
        }

        $payments = $query->latest()->paginate(50);

        return view('admin.finance.payments.history', compact('payments'));
    }

    public function invoices(Request $request)
    {
        $query = Order::with(['user', 'seller.user'])
            ->where('status', 'completed');

        // Filter by date
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(50);

        return view('admin.finance.invoices', compact('orders'));
    }

    public function generateInvoice(Order $order)
    {
        $order->load(['user', 'seller.user', 'items.product', 'items.variant']);

        // Generate PDF invoice
        $pdf = \PDF::loadView('admin.finance.invoice-pdf', compact('order'));

        return $pdf->stream('invoice-' . $order->order_no . '.pdf');
    }

    public function downloadInvoice(Order $order)
    {
        $order->load(['user', 'seller.user', 'items.product', 'items.variant']);

        $pdf = \PDF::loadView('admin.finance.invoice-pdf', compact('order'));

        return $pdf->download('invoice-' . $order->order_no . '.pdf');
    }
}
