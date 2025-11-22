<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Seller;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Notifications\BuyerStatusUpdated;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function sellers(Request $request)
    {
        $query = Seller::with('user')->withCount(['products', 'orders']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('shop_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by verification status
        if ($request->has('verified')) {
            $query->where('verified', $request->verified);
        }

        // Filter by user status
        if ($request->has('status')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $sellers = $query->latest()->paginate(20);

        // Statistics
        $stats = [
            'total_sellers' => Seller::count(),
            'verified_sellers' => Seller::where('verified', true)->count(),
            'pending_verification' => Seller::where('verified', false)->count(),
            'active_sellers' => Seller::whereHas('user', function($q) {
                $q->where('status', 'active');
            })->count(),
        ];

        return view('admin.users.sellers', compact('sellers', 'stats'));
    }

    public function showSeller(Seller $seller)
    {
        $seller->load(['user', 'products' => function($query) {
            $query->latest()->take(10);
        }, 'orders' => function($query) {
            $query->latest()->take(10);
        }]);

        // Calculate seller statistics
        $sellerStats = [
            'total_products' => $seller->products()->count(),
            'active_products' => $seller->products()->where('is_active', true)->count(),
            'total_orders' => $seller->orders()->count(),
            'pending_orders' => $seller->orders()->where('status', 'pending')->count(),
            'total_sales' => $seller->orders()->where('status', 'completed')->sum('total_amount') ?? 0,
            'total_commission' => $seller->commissions()->sum('commission_amount') ?? 0,
            'pending_payout' => $seller->payouts()->where('status', 'pending')->sum('amount') ?? 0,
        ];

        // Sales data for the last 30 days
        $salesData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $salesData['dates'][] = now()->subDays($i)->format('M d');
            $salesData['sales'][] = $seller->orders()
                ->whereDate('created_at', $date)
                ->where('status', 'completed')
                ->count();
        }

        // Top products performance
        $productPerformance = $seller->products()
            ->withCount(['orderItems as total_sold' => function($query) {
                $query->selectRaw('sum(quantity)');
            }])
            ->having('total_sold', '>', 0)
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        return view('admin.users.show', compact('seller', 'sellerStats', 'salesData', 'productPerformance'));
    }

    public function showBuyer(User $buyer)
    {
        // Ensure the user is a buyer
        if ($buyer->role !== 'buyer') {
            abort(404);
        }

        $buyer->load([
            'orders' => function($query) {
                $query->latest()->take(10);
            },
            'reviews',
            'vouchers',
            'loyaltyPoints',
            'carts'
        ]);

        // Calculate buyer statistics
        $buyerStats = [
            'total_orders' => $buyer->orders()->count(),
            'pending_orders' => $buyer->orders()->where('status', 'pending')->count(),
            'completed_orders' => $buyer->orders()->where('status', 'completed')->count(),
            'cancelled_orders' => $buyer->orders()->where('status', 'cancelled')->count(),
            'total_spent' => $buyer->orders()->where('status', 'completed')->sum('total_amount') ?? 0,
            'average_order_value' => $buyer->orders()->where('status', 'completed')->avg('total_amount') ?? 0,
            'loyalty_points' => $buyer->loyaltyPoints()->sum('points') ?? 0,
            'active_vouchers' => $buyer->vouchers()->where('expires_at', '>', now())->count(),
            'total_reviews' => $buyer->reviews()->count(),
            'cart_items' => $buyer->carts()->sum('quantity') ?? 0,
        ];

        // Order history data for the last 30 days
        $orderData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $orderData['dates'][] = now()->subDays($i)->format('M d');
            $orderData['orders'][] = $buyer->orders()
                ->whereDate('created_at', $date)
                ->count();
        }

        return view('admin.users.buyer-show', compact('buyer', 'buyerStats', 'orderData'));
    }

    public function buyers(Request $request)
    {
        $query = User::buyers()->withCount('orders');

        // Add status counts to the query
        $stats = [
            'total_buyers' => User::buyers()->count(),
            'active_buyers' => User::buyers()->where('status', 'active')->count(),
            'inactive_buyers' => User::buyers()->where('status', 'inactive')->count(),
            'suspended_buyers' => User::buyers()->where('status', 'suspended')->count(),
        ];

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $buyers = $query->latest()->paginate(20);

        // Statistics
        $stats = [
            'total_buyers' => User::buyers()->count(),
            'verified_buyers' => User::buyers()->whereNotNull('email_verified_at')->count(),
            'active_buyers' => User::buyers()->where('status', 'active')->count(),
            'inactive_buyers' => User::buyers()->where('status', 'inactive')->count(),
            'suspended_buyers' => User::buyers()->where('status', 'suspended')->count(),
        ];

        return view('admin.users.buyers', compact('buyers', 'stats'));
    }

    public function admins(Request $request)
    {
        $query = User::admins()->with('admin');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        $admins = $query->latest()->paginate(20);

        return view('admin.users.admins', compact('admins'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $user->update($validated);

        // If user is a seller, update shop information
        if ($user->isSeller() && $user->seller) {
            $request->validate([
                'shop_name' => 'required|string|max:255',
                'verified' => 'boolean',
            ]);

            $user->seller->update([
                'shop_name' => $request->shop_name,
                'verified' => $request->verified ?? false,
            ]);
        }

        return redirect()->route('admin.users.' . $user->role . 's')
            ->with('success', 'User updated successfully.');
    }

    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,suspended'
        ]);

        $user->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'User status updated successfully.'
        ]);
    }

    public function suspendSeller(Seller $seller)
    {
        $seller->user->update(['status' => 'suspended']);

        return redirect()->back()
            ->with('success', 'Seller suspended successfully.');
    }

    public function activateSeller(Seller $seller)
    {
        $seller->user->update(['status' => 'active']);

        return redirect()->back()
            ->with('success', 'Seller activated successfully.');
    }

    public function updateSeller(Seller $seller, Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:20',
            'bank_account_name' => 'nullable|string|max:255',
        ]);

        $seller->update($validated);

        return redirect()->route('admin.users.sellers.show', $seller)
            ->with('success', 'Seller updated successfully.');
    }

    public function verifySeller(Seller $seller)
    {
        $seller->update(['verified' => true]);

        return redirect()->back()
            ->with('success', 'Seller verified successfully.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting your own account
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->back()
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Update buyer account status
     */
    public function updateBuyerStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,suspended',
            'reason' => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();

        try {
            $buyer = User::where('role', 'buyer')->findOrFail($id);
            $oldStatus = $buyer->status;
            $newStatus = $request->status;

            // Prevent status change if same
            if ($oldStatus === $newStatus) {
                return redirect()->back()->with('warning', 'Buyer status is already set to ' . $newStatus);
            }

            // Update buyer status
            $buyer->update([
                'status' => $newStatus,
                'status_updated_at' => now(),
                'status_update_reason' => $request->reason
            ]);

            // Handle specific status actions
            $this->handleStatusChangeActions($buyer, $oldStatus, $newStatus, $request->reason);

            // Log activity
            activity()
                ->causedBy(auth()->user())
                ->performedOn($buyer)
                ->withProperties([
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'reason' => $request->reason,
                    'ip_address' => $request->ip()
                ])
                ->log('updated buyer account status');

            // Send notification to buyer
            if (config('app.send_buyer_status_notifications')) {
                $buyer->notify(new BuyerStatusUpdated($buyer, $newStatus, $request->reason));
            }

            DB::commit();

            $message = $this->getStatusUpdateMessage($oldStatus, $newStatus);
            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Buyer status update failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Failed to update buyer status. Please try again.');
        }
    }

    /**
     * Handle specific actions based on status change
     */
    private function handleStatusChangeActions($buyer, $oldStatus, $newStatus, $reason)
    {
        switch ($newStatus) {
            case 'suspended':
                $this->handleSuspension($buyer, $reason);
                break;

            case 'active':
                $this->handleActivation($buyer);
                break;

            case 'inactive':
                $this->handleInactivation($buyer);
                break;
        }
    }

    /**
     * Handle buyer account suspension
     */
    private function handleSuspension($buyer, $reason)
    {
        // Cancel pending orders
        $pendingOrders = Order::where('user_id', $buyer->id)
                            ->whereIn('status', ['pending', 'confirmed', 'processing'])
                            ->get();

        foreach ($pendingOrders as $order) {
            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => 'Buyer account suspended'
            ]);

            // Log order cancellation
            activity()
                ->causedBy(auth()->user())
                ->performedOn($order)
                ->withProperties([
                    'reason' => 'Buyer account suspended',
                    'buyer_id' => $buyer->id
                ])
                ->log('cancelled order due to buyer suspension');
        }

        // Clear shopping cart
        Cart::where('user_id', $buyer->id)->delete();

        // Log suspension details
        \Log::info("Buyer account suspended", [
            'buyer_id' => $buyer->id,
            'buyer_email' => $buyer->email,
            'reason' => $reason,
            'pending_orders_cancelled' => $pendingOrders->count(),
            'suspended_by' => auth()->user()->id
        ]);
    }

    /**
     * Handle buyer account activation
     */
    private function handleActivation($buyer)
    {
        // Log activation
        \Log::info("Buyer account activated", [
            'buyer_id' => $buyer->id,
            'buyer_email' => $buyer->email,
            'activated_by' => auth()->user()->id
        ]);

        // Send welcome back email if previously suspended
        if ($buyer->wasChanged('status') && $buyer->getOriginal('status') === 'suspended') {
            // Implementation for welcome back email
        }
    }

    /**
     * Handle buyer account inactivation
     */
    private function handleInactivation($buyer)
    {
        // Log inactivation
        \Log::info("Buyer account marked as inactive", [
            'buyer_id' => $buyer->id,
            'buyer_email' => $buyer->email,
            'inactivated_by' => auth()->user()->id
        ]);
    }

    /**
     * Get appropriate success message based on status change
     */
    private function getStatusUpdateMessage($oldStatus, $newStatus)
    {
        $messages = [
            'active_suspended' => 'Buyer account has been suspended successfully. All pending orders have been cancelled.',
            'inactive_suspended' => 'Buyer account has been suspended successfully.',
            'suspended_active' => 'Buyer account has been activated successfully.',
            'suspended_inactive' => 'Buyer account has been reactivated and marked as inactive.',
            'active_inactive' => 'Buyer account has been marked as inactive.',
            'inactive_active' => 'Buyer account has been activated successfully.',
        ];

        $key = "{$oldStatus}_{$newStatus}";
        return $messages[$key] ?? 'Buyer status updated successfully.';
    }

    /**
     * Bulk update buyer statuses
     */
    public function bulkUpdateBuyerStatus(Request $request)
    {
        $request->validate([
            'buyer_ids' => 'required|array',
            'buyer_ids.*' => 'exists:users,id',
            'status' => 'required|in:active,inactive,suspended',
            'reason' => 'nullable|string|max:500'
        ]);

        $updatedCount = 0;
        $failedCount = 0;

        foreach ($request->buyer_ids as $buyerId) {
            try {
                $buyer = User::where('role', 'buyer')->find($buyerId);

                if ($buyer && $buyer->status !== $request->status) {
                    $buyer->update([
                        'status' => $request->status,
                        'status_updated_at' => now(),
                        'status_update_reason' => $request->reason
                    ]);

                    $this->handleStatusChangeActions($buyer, $buyer->status, $request->status, $request->reason);
                    $updatedCount++;
                }
            } catch (\Exception $e) {
                $failedCount++;
                \Log::error("Bulk status update failed for buyer {$buyerId}: " . $e->getMessage());
            }
        }

        $message = "Successfully updated {$updatedCount} buyer accounts.";
        if ($failedCount > 0) {
            $message .= " Failed to update {$failedCount} accounts.";
        }

        return redirect()->back()->with(
            $failedCount > 0 ? 'warning' : 'success',
            $message
        );
    }

    /**
     * Get buyer status history
     */
    public function getBuyerStatusHistory($id)
    {
        $buyer = User::where('role', 'buyer')->findOrFail($id);

        $history = DB::table('activity_log')
            ->where('subject_type', User::class)
            ->where('subject_id', $buyer->id)
            ->where('description', 'like', '%status%')
            ->orderBy('created_at', 'desc')
            ->get(['description', 'properties', 'created_at', 'causer_id']);

        return response()->json([
            'history' => $history,
            'current_status' => $buyer->status,
            'status_updated_at' => $buyer->status_updated_at,
            'status_update_reason' => $buyer->status_update_reason
        ]);
    }

    /**
     * Get buyer stats for modal
     */
    public function getBuyerStats($id)
    {
        $buyer = User::where('role', 'buyer')->findOrFail($id);

        $pendingOrders = Order::where('user_id', $buyer->id)
                            ->whereIn('status', ['pending', 'confirmed', 'processing'])
                            ->count();

        $cartItems = Cart::where('user_id', $buyer->id)->count();

        return response()->json([
            'pending_orders' => $pendingOrders,
            'cart_items' => $cartItems
        ]);
    }
}
