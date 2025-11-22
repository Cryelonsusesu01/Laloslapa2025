<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        $query = Notification::where('user_id', auth()->id());

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('is_read', $request->status === 'read');
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('seller.notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, Notification $notification)
    {
        // Ensure notification belongs to current user
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->update(['status' => 'read']);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', auth()->id())
            ->where('user_type', 'seller')
            ->where('status', 'unread')
            ->update(['status' => 'read']);
        return response()->json(['success' => true]);
    }
}
