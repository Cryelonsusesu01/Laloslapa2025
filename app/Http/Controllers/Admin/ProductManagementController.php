<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use App\Models\Review;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Http\Controllers\Requests\Admin\ProductStoreRequest;

class ProductManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'seller']);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhereHas('seller', function($q) use ($search) {
                      $q->where('shop_name', 'like', "%{$search}%");
                  });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        // Filter by brand
        if ($request->has('brand') && !empty($request->brand)) {
            $query->where('brand_id', $request->brand);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);

        $categories = Category::whereNotNull('parent_id')->get();
        $brands = Brand::all();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::whereNotNull('parent_id')->get();
        $brands = Brand::all();
        $sellers = Seller::all();
        $attributes = ProductAttribute::with('values')->get();

        return view('admin.products.create', compact('categories', 'brands', 'sellers', 'attributes'));
    }

    public function store(ProductStoreRequest $request)
    {
        $validated = $request->validated();

        // Handle image uploads
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
        }

        $product = Product::create([
            'seller_id' => $validated['seller_id'],
            'category_id' => $validated['category_id'],
            'brand_id' => $validated['brand_id'],
            'sku' => $validated['sku'] ?? 'SKU' . Str::random(8),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'short_desc' => $validated['short_desc'],
            'long_desc' => $validated['long_desc'],
            'is_active' => $request->has('is_active'),
            'type' => $validated['type'],
            'base_price' => $validated['base_price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'weight' => $validated['weight'],
            'dimensions' => [
                'length' => $validated['length'] ?? 0,
                'width' => $validated['width'] ?? 0,
                'height' => $validated['height'] ?? 0,
            ],
            'attributes' => $validated['attributes'] ?? [],
            'images' => $images,
        ]);

        // Handle product variants if type is variable
        if ($validated['type'] === 'variable' && isset($validated['variants'])) {
            foreach ($validated['variants'] as $variantData) {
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

        return redirect()->route('admin.products.index')
                        ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'seller', 'variants', 'reviews.user']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['variants', 'category', 'brand', 'seller']);

        $categories = Category::whereNotNull('parent_id')->get();
        $brands = Brand::all();
        $sellers = Seller::all();
        $attributes = ProductAttribute::with('values')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands', 'sellers', 'attributes'));
    }

    public function update(ProductStoreRequest $request, Product $product)
    {
        $validated = $request->validated();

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
            'seller_id' => $validated['seller_id'],
            'category_id' => $validated['category_id'],
            'brand_id' => $validated['brand_id'],
            'sku' => $validated['sku'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'short_desc' => $validated['short_desc'],
            'long_desc' => $validated['long_desc'],
            'is_active' => $request->has('is_active'),
            'type' => $validated['type'],
            'base_price' => $validated['base_price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'weight' => $validated['weight'],
            'dimensions' => [
                'length' => $validated['length'] ?? 0,
                'width' => $validated['width'] ?? 0,
                'height' => $validated['height'] ?? 0,
            ],
            'attributes' => $validated['attributes'] ?? [],
            'images' => $images,
        ]);

        // Handle product variants
        if ($validated['type'] === 'variable' && isset($validated['variants'])) {
            // Delete existing variants
            $product->variants()->delete();

            // Create new variants
            foreach ($validated['variants'] as $variantData) {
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

        return redirect()->route('admin.products.index')
                        ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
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

        return redirect()->route('admin.products.index')
                        ->with('success', 'Product deleted successfully.');
    }

    public function updateStatus(Request $request, Product $product)
    {
        $request->validate([
            'status' => 'required|boolean',
        ]);

        $product->update(['is_active' => $request->status]);

        return response()->json(['success' => true]);
    }

    // Reviews Management
    public function reviews(Request $request)
    {
        $query = Review::with(['product', 'user']);

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.products.reviews', compact('reviews'));
    }

    public function pendingReviews()
    {
        $reviews = Review::with(['product', 'user'])
                        ->where('status', 'pending')
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);

        return view('admin.products.reviews', compact('reviews'));
    }

    public function approvedReviews()
    {
        $reviews = Review::with(['product', 'user'])
                        ->where('status', 'approved')
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);

        return view('admin.products.reviews', compact('reviews'));
    }

    public function approveReview(Review $review)
    {
        $review->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Review approved successfully.');
    }

    public function rejectReview(Review $review)
    {
        $review->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Review rejected successfully.');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();

        return redirect()->back()->with('success', 'Review deleted successfully.');
    }

    // Categories Management
    public function categories()
    {
        $categories = Category::with('parent')->orderBy('created_at', 'desc')->get();

        return view('admin.products.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'image' => $imagePath,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        $imagePath = $category->image;
        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'image' => $imagePath,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('success', 'Category updated successfully.');
    }

    public function destroyCategory(Category $category)
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete category with existing products.');
        }

        // Delete image
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully.');
    }

    // Attributes Management
    public function attributes()
    {
        $attributes = ProductAttribute::with('values')->orderBy('created_at', 'desc')->get();

        return view('admin.products.categories.attributes', compact('attributes'));
    }

    public function storeAttribute(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,select,color',
            'is_required' => 'boolean',
            'is_filterable' => 'boolean',
            'values' => 'nullable|array',
            'values.*' => 'string|max:255',
        ]);

        $attribute = ProductAttribute::create([
            'name' => $request->name,
            'type' => $request->type,
            'is_required' => $request->has('is_required'),
            'is_filterable' => $request->has('is_filterable'),
        ]);

        // Create attribute values if provided
        if ($request->has('values') && is_array($request->values)) {
            foreach ($request->values as $value) {
                if (!empty($value)) {
                    ProductAttributeValue::create([
                        'attribute_id' => $attribute->id,
                        'value' => $value,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Attribute created successfully.');
    }

    public function updateAttribute(Request $request, ProductAttribute $attribute)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,select,color',
            'is_required' => 'boolean',
            'is_filterable' => 'boolean',
            'values' => 'nullable|array',
            'values.*' => 'string|max:255',
        ]);

        $attribute->update([
            'name' => $request->name,
            'type' => $request->type,
            'is_required' => $request->has('is_required'),
            'is_filterable' => $request->has('is_filterable'),
        ]);

        // Update attribute values
        if ($request->has('values') && is_array($request->values)) {
            // Delete existing values
            $attribute->values()->delete();

            // Create new values
            foreach ($request->values as $value) {
                if (!empty($value)) {
                    ProductAttributeValue::create([
                        'attribute_id' => $attribute->id,
                        'value' => $value,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Attribute updated successfully.');
    }

    public function destroyAttribute(ProductAttribute $attribute)
    {
        // Check if attribute is used by products
        if ($attribute->products()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete attribute used by products.');
        }

        $attribute->values()->delete();
        $attribute->delete();

        return redirect()->back()->with('success', 'Attribute deleted successfully.');
    }

    public function generateSku()
    {
        do {
            $sku = 'SKU' . strtoupper(Str::random(8));
        } while (Product::where('sku', $sku)->exists() || ProductVariant::where('sku', $sku)->exists());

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
