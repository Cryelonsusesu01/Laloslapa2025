<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Shipment;
use App\Models\ShippingCost;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function couriers(Request $request)
    {
        $query = Courier::query();

        // Filter by status
        if ($request->has('active')) {
            $query->where('active', $request->active);
        }

        $couriers = $query->latest()->paginate(20);

        return view('admin.shipping.couriers', compact('couriers'));
    }

    public function storeCourier(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:couriers,code',
            'name' => 'required|string|max:255',
            'active' => 'boolean',
            'base_cost' => 'required|numeric|min:0',
            'service_types' => 'nullable|array'
        ]);

        Courier::create($validated);

        return redirect()->back()
            ->with('success', 'Courier created successfully.');
    }

    public function updateCourier(Request $request, Courier $courier)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:couriers,code,' . $courier->id,
            'name' => 'required|string|max:255',
            'active' => 'boolean',
            'base_cost' => 'required|numeric|min:0',
            'service_types' => 'nullable|array'
        ]);

        $courier->update($validated);

        return redirect()->back()
            ->with('success', 'Courier updated successfully.');
    }

    public function destroyCourier(Courier $courier)
    {
        $courier->delete();

        return redirect()->back()
            ->with('success', 'Courier deleted successfully.');
    }

    public function shippingCosts(Request $request)
    {
        $query = ShippingCost::with('courier');

        // Filter by courier
        if ($request->has('courier_id')) {
            $query->where('courier_id', $request->courier_id);
        }

        $shippingCosts = $query->latest()->paginate(20);
        $couriers = Courier::active()->get();

        return view('admin.shipping.costs', compact('shippingCosts', 'couriers'));
    }

    public function storeShippingCost(Request $request)
    {
        $validated = $request->validate([
            'courier_id' => 'required|exists:couriers,id',
            'origin_city' => 'required|string|max:255',
            'destination_city' => 'required|string|max:255',
            'weight_min' => 'required|numeric|min:0',
            'weight_max' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        ShippingCost::create($validated);

        return redirect()->back()
            ->with('success', 'Shipping cost created successfully.');
    }

    public function updateShippingCost(Request $request, ShippingCost $shippingCost)
    {
        $validated = $request->validate([
            'courier_id' => 'required|exists:couriers,id',
            'origin_city' => 'required|string|max:255',
            'destination_city' => 'required|string|max:255',
            'weight_min' => 'required|numeric|min:0',
            'weight_max' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $shippingCost->update($validated);

        return redirect()->back()
            ->with('success', 'Shipping cost updated successfully.');
    }

    public function tracking(Request $request)
    {
        $query = Shipment::with(['order.user', 'courier']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tracking_no', 'like', "%{$search}%")
                  ->orWhereHas('order', function($q) use ($search) {
                      $q->where('order_no', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->paginate(20);

        return view('admin.shipping.tracking', compact('shipments'));
    }

    public function updateShipmentStatus(Request $request, Shipment $shipment)
    {
        $request->validate([
            'status' => 'required|in:pending,packed,shipped,in_transit,out_for_delivery,delivered,failed'
        ]);

        $oldStatus = $shipment->status;
        $newStatus = $request->status;

        $shipment->update(['status' => $newStatus]);

        // Update timestamps
        if ($newStatus === 'shipped' && !$shipment->shipped_at) {
            $shipment->update(['shipped_at' => now()]);
        } elseif ($newStatus === 'delivered' && !$shipment->delivered_at) {
            $shipment->update(['delivered_at' => now()]);

            // Update order status
            $shipment->order->update(['status' => 'completed']);
        }

        // Log status change
        activity()
            ->performedOn($shipment)
            ->withProperties([
                'old_status' => $oldStatus,
                'new_status' => $newStatus
            ])
            ->log('shipment_status_updated');

        return response()->json([
            'success' => true,
            'message' => 'Shipment status updated successfully.'
        ]);
    }
}
