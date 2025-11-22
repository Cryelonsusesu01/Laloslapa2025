<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        $query = Product::with(['category', 'brand'])
            ->where('seller_id', $seller->id);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);

        $categories = Category::whereNotNull('parent_id')->get();

        // Calculate statistics
        $stats = [
            'total_products' => Product::where('seller_id', $seller->id)->count(),
            'active_products' => Product::where('seller_id', $seller->id)->where('is_active', true)->count(),
            'inactive_products' => Product::where('seller_id', $seller->id)->where('is_active', false)->count(),
            'out_of_stock' => Product::where('seller_id', $seller->id)->where('stock_quantity', 0)->count(),
            'low_stock' => Product::where('seller_id', $seller->id)->where('stock_quantity', '>', 0)->where('stock_quantity', '<=', 5)->count(),
            'total_variants' => \App\Models\ProductVariant::whereHas('product', function($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->count(),
            'total_sold' => \App\Models\OrderItem::whereHas('product', function($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->sum('quantity'),
        ];

        return view('seller.products.index', compact('products', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = Category::whereNotNull('parent_id')->get();
        $brands = Brand::all();
        $attributes = ProductAttribute::with('values')->get();

        return view('seller.products.create', compact('categories', 'brands', 'attributes'));
    }

    public function store(Request $request)
    {
        $seller = auth()->user()->seller;

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'sku' => 'required|string|unique:products,sku',
            'name' => 'required|string|max:255',
            'short_desc' => 'required|string',
            'long_desc' => 'required|string',
            'type' => 'required|in:simple,variable',
            'base_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:base_price',
            'stock_quantity' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'attributes' => 'nullable|array',
            'variants' => 'nullable|array',
        ]);

        // Handle image uploads
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
        }

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'sku' => $request->sku,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'short_desc' => $request->short_desc,
            'long_desc' => $request->long_desc,
            'is_active' => $request->has('is_active'),
            'type' => $request->type,
            'base_price' => $request->base_price,
            'sale_price' => $request->sale_price,
            'stock_quantity' => $request->stock_quantity,
            'weight' => $request->weight,
            'dimensions' => [
                'length' => $request->length ?? 0,
                'width' => $request->width ?? 0,
                'height' => $request->height ?? 0,
            ],
            'attributes' => $request->attributes ?? [],
            'images' => $images,
        ]);

        // Handle product variants if type is variable
        if ($request->type === 'variable' && isset($request->variants)) {
            foreach ($request->variants as $variantData) {
                $product->variants()->create([
                    'sku' => $variantData['sku'] ?? $product->sku . '-' . Str::random(4),
                    'variant_name' => $variantData['variant_name'],
                    'price_diff' => $variantData['price_diff'] ?? 0,
                    'stock_quantity' => $variantData['stock_quantity'],
                    'attributes' => $variantData['attributes'],
                    'is_active' => true,
                ]);
            }
        }

        return redirect()->route('seller.products.index')
                        ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        // Ensure seller owns this product
        if ($product->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        $product->load(['category', 'brand', 'variants', 'reviews.user']);

        return view('seller.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        // Ensure seller owns this product
        if ($product->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        $product->load(['variants', 'category', 'brand']);

        $categories = Category::whereNotNull('parent_id')->get();
        $brands = Brand::all();
        $attributes = ProductAttribute::with('values')->get();

        return view('seller.products.edit', compact('product', 'categories', 'brands', 'attributes'));
    }

    public function update(Request $request, Product $product)
    {
        // Ensure seller owns this product
        if ($product->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'short_desc' => 'required|string',
            'long_desc' => 'required|string',
            'type' => 'required|in:simple,variable',
            'base_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:base_price',
            'stock_quantity' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'attributes' => 'nullable|array',
            'variants' => 'nullable|array',
        ]);

        // Handle image uploads
        $images = $product->images ?? [];
        if ($request->hasFile('images')) {
            // Delete old images if replacing
            if ($request->has('replace_images')) {
                foreach ($images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
                $images = [];
            }

            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
        }

        $product->update([
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'sku' => $request->sku,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'short_desc' => $request->short_desc,
            'long_desc' => $request->long_desc,
            'is_active' => $request->has('is_active'),
            'type' => $request->type,
            'base_price' => $request->base_price,
            'sale_price' => $request->sale_price,
            'stock_quantity' => $request->stock_quantity,
            'weight' => $request->weight,
            'dimensions' => [
                'length' => $request->length ?? 0,
                'width' => $request->width ?? 0,
                'height' => $request->height ?? 0,
            ],
            'attributes' => $request->attributes ?? [],
            'images' => $images,
        ]);

        // Handle product variants
        if ($request->type === 'variable' && isset($request->variants)) {
            // Delete existing variants
            $product->variants()->delete();

            // Create new variants
            foreach ($request->variants as $variantData) {
                $product->variants()->create([
                    'sku' => $variantData['sku'] ?? $product->sku . '-' . Str::random(4),
                    'variant_name' => $variantData['variant_name'],
                    'price_diff' => $variantData['price_diff'] ?? 0,
                    'stock_quantity' => $variantData['stock_quantity'],
                    'attributes' => $variantData['attributes'],
                    'is_active' => true,
                ]);
            }
        }

        return redirect()->route('seller.products.index')
                        ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Ensure seller owns this product
        if ($product->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        // Delete associated images
        if ($product->images) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        // Delete variants
        $product->variants()->delete();

        // Delete reviews
        $product->reviews()->delete();

        $product->delete();

        return redirect()->route('seller.products.index')
                        ->with('success', 'Product deleted successfully.');
    }

    public function updateStatus(Request $request, Product $product)
    {
        // Ensure seller owns this product
        if ($product->seller_id !== auth()->user()->seller->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|boolean',
        ]);

        $product->update(['is_active' => $request->status]);

        return response()->json(['success' => true]);
    }

    public function reviews(Request $request)
    {
        $seller = auth()->user()->seller;

        $query = Review::with(['product', 'user'])
            ->whereHas('product', function($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            });

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('seller.products.reviews', compact('reviews'));
    }

    public function generateSku()
    {
        $seller = auth()->user()->seller;

        do {
            $sku = 'SELLER-' . $seller->id . '-' . strtoupper(Str::random(6));
        } while (Product::where('sku', $sku)->exists() || \App\Models\ProductVariant::where('sku', $sku)->exists());

        return response()->json(['sku' => $sku]);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products/temp', 'public');
            $url = Storage::disk('public')->url($path);

            return response()->json([
                'path' => $path,
                'url' => $url,
            ]);
        }

        return response()->json(['error' => 'No image uploaded'], 400);
    }
}
