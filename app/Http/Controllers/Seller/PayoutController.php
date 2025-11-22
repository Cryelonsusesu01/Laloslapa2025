<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        $query = Payout::where('seller_id', $seller->id);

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

        $payouts = $query->latest()->paginate(20);

        // Calculate earnings stats
        $earnings = [
            'available_balance' => $seller->available_balance ?? 0,
            'total_earnings' => $seller->total_earnings ?? 0,
            'pending_payouts' => $payouts->where('status', 'pending')->sum('amount'),
            'paid_out' => $payouts->where('status', 'completed')->sum('amount'),
        ];

        $minPayoutAmount = config('system.minimum_payout_amount', 100);
        $payoutFee = config('system.payout_fee', 0);

        // Get payout methods (assuming there's a PayoutMethod model)
        $payoutMethods = collect(); // Placeholder - implement based on your PayoutMethod model

        return view('seller.payouts.index', compact('payouts', 'earnings', 'minPayoutAmount', 'payoutMethods', 'payoutFee'));
    }

    public function create()
    {
        $seller = auth()->user()->seller;

        $availableBalance = $seller->available_balance ?? 0;
        $minimumPayout = config('system.minimum_payout_amount', 100);

        // Check if seller has enough balance
        if ($availableBalance < $minimumPayout) {
            return redirect()->back()
                ->with('error', "Minimum payout amount is {$minimumPayout}. Your available balance is {$availableBalance}.");
        }

        return view('seller.payouts.create', compact('availableBalance', 'minimumPayout'));
    }

    public function store(Request $request)
    {
        $seller = auth()->user()->seller;

        $request->validate([
            'amount' => 'required|numeric|min:' . config('system.minimum_payout_amount', 100),
            'payment_method' => 'required|in:bank_transfer,paypal,stripe',
            'account_details' => 'required|array',
        ]);

        $amount = $request->amount;
        $availableBalance = $seller->available_balance ?? 0;

        // Check if seller has enough balance
        if ($amount > $availableBalance) {
            return redirect()->back()
                ->with('error', 'Insufficient balance for this payout request.');
        }

        DB::transaction(function () use ($seller, $request, $amount) {
            // Create payout request
            Payout::create([
                'seller_id' => $seller->id,
                'amount' => $amount,
                'payment_method' => $request->payment_method,
                'account_details' => $request->account_details,
                'status' => 'pending',
                'requested_at' => now(),
            ]);

            // Deduct from seller's available balance
            $seller->decrement('available_balance', $amount);
        });

        return redirect()->route('seller.payouts.index')
                        ->with('success', 'Payout request submitted successfully.');
    }

    public function show(Payout $payout)
    {
        // Ensure seller owns this payout
        if ($payout->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        return view('seller.payouts.show', compact('payout'));
    }

    public function commissions(Request $request)
    {
        $seller = auth()->user()->seller;

        $query = Commission::with(['order.user'])
            ->where('seller_id', $seller->id);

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

        $commissions = $query->latest()->paginate(20);

        $stats = [
            'total_commissions' => $commissions->sum('commission_amount'),
            'total_marketplace_fees' => $commissions->sum('marketplace_fee'),
            'unpaid_commissions' => $commissions->where('status', 'unpaid')->sum('commission_amount'),
            'paid_commissions' => $commissions->where('status', 'paid')->sum('commission_amount'),
        ];

        return view('seller.commissions.index', compact('commissions', 'stats'));
    }
}
