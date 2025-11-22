<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $seller = auth()->user()->seller;

        return view('seller.settings.index', compact('seller'));
    }

    public function update(Request $request)
    {
        $seller = auth()->user()->seller;

        $request->validate([
            'notification_email' => 'boolean',
            'notification_sms' => 'boolean',
            'notification_push' => 'boolean',
            'auto_approve_reviews' => 'boolean',
            'low_stock_alert' => 'boolean',
            'order_alert' => 'boolean',
        ]);

        $seller->update([
            'notification_email' => $request->boolean('notification_email'),
            'notification_sms' => $request->boolean('notification_sms'),
            'notification_push' => $request->boolean('notification_push'),
            'auto_approve_reviews' => $request->boolean('auto_approve_reviews'),
            'low_stock_alert' => $request->boolean('low_stock_alert'),
            'order_alert' => $request->boolean('order_alert'),
        ]);

        return back()->with('success', 'Settings updated successfully.');
    }
}
