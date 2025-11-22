<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Voucher;
use App\Models\FlashSale;
use App\Models\Campaign;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PromotionController extends Controller
{
    public function banners(Request $request)
    {
        $query = Banner::query();

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $banners = $query->orderBy('sort_order')->paginate(20);

        return view('admin.promotions.banners', compact('banners'));
    }

    public function storeBanner(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'url' => 'nullable|url',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('banners', 'public');
            $validated['image'] = $path;
        }

        Banner::create($validated);

        return redirect()->back()
            ->with('success', 'Banner created successfully.');
    }

    public function updateBanner(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'url' => 'nullable|url',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($banner->image) {
                \Storage::disk('public')->delete($banner->image);
            }

            $path = $request->file('image')->store('banners', 'public');
            $validated['image'] = $path;
        }

        $banner->update($validated);

        return redirect()->back()
            ->with('success', 'Banner updated successfully.');
    }

    public function destroyBanner(Banner $banner)
    {
        // Delete image
        if ($banner->image) {
            \Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return redirect()->back()
            ->with('success', 'Banner deleted successfully.');
    }

    public function vouchers(Request $request)
    {
        $query = Coupon::query();

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'expired') {
                $query->expired();
            }
        }

        $vouchers = $query->latest()->paginate(20);

        return view('admin.promotions.vouchers', compact('vouchers'));
    }

    public function storeVoucher(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'type' => 'required|in:percentage,fixed_amount',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'usage_limit_total' => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after:valid_from',
            'enabled' => 'boolean'
        ]);

        Coupon::create($validated);

        return redirect()->back()
            ->with('success', 'Voucher created successfully.');
    }

    public function updateVoucher(Request $request, Coupon $voucher)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $voucher->id,
            'type' => 'required|in:percentage,fixed_amount',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'usage_limit_total' => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after:valid_from',
            'enabled' => 'boolean'
        ]);

        $voucher->update($validated);

        return redirect()->back()
            ->with('success', 'Voucher updated successfully.');
    }

    public function destroyVoucher(Coupon $voucher)
    {
        $voucher->delete();

        return redirect()->back()
            ->with('success', 'Voucher deleted successfully.');
    }

    public function flashSales(Request $request)
    {
        $query = FlashSale::with('products');

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'upcoming') {
                $query->upcoming();
            }
        }

        $flashSales = $query->latest()->paginate(20);

        return view('admin.promotions.flash-sales', compact('flashSales'));
    }

    public function storeFlashSale(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percentage' => 'required|numeric|min:1|max:100',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'is_active' => 'boolean'
        ]);

        FlashSale::create($validated);

        return redirect()->back()
            ->with('success', 'Flash sale created successfully.');
    }

    public function updateFlashSale(Request $request, FlashSale $flashSale)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percentage' => 'required|numeric|min:1|max:100',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'is_active' => 'boolean'
        ]);

        $flashSale->update($validated);

        return redirect()->back()
            ->with('success', 'Flash sale updated successfully.');
    }

    public function destroyFlashSale(FlashSale $flashSale)
    {
        $flashSale->delete();

        return redirect()->back()
            ->with('success', 'Flash sale deleted successfully.');
    }

    public function addFlashSaleProduct(Request $request, FlashSale $flashSale)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock_quantity' => 'required|integer|min:1'
        ]);

        $flashSale->addProduct($request->product_id, $request->stock_quantity);

        return redirect()->back()
            ->with('success', 'Product added to flash sale successfully.');
    }

    public function removeFlashSaleProduct(FlashSale $flashSale, Product $product)
    {
        $flashSale->products()->detach($product->id);

        return redirect()->back()
            ->with('success', 'Product removed from flash sale successfully.');
    }
}
