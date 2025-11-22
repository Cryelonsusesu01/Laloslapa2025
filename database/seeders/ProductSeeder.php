<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Seller;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding products...');

        $categories = Category::whereNotNull('parent_id')->get();
        $brands = Brand::all();
        $sellers = Seller::all();

        $products = [
            // Electronics - Smartphones
            [
                'name' => 'Samsung Galaxy S25 Ultra',
                'short_desc' => 'Flagship smartphone with advanced camera system',
                'long_desc' => 'The Samsung Galaxy S25 Ultra features a revolutionary camera system, powerful processor, and stunning display. With 5G connectivity and all-day battery life.',
                'base_price' => 15999000,
                'sale_price' => 14999000,
                'stock_quantity' => 50,
                'weight' => 0.228,
                'category' => 'smartphones',
                'brand' => 'Samsung',
            ],
            [
                'name' => 'iPhone 16 Pro Max',
                'short_desc' => 'Latest iPhone with A18 Bionic chip',
                'long_desc' => 'iPhone 16 Pro Max features the powerful A18 Bionic chip, professional camera system, and Ceramic Shield front cover.',
                'base_price' => 18999000,
                'sale_price' => null,
                'stock_quantity' => 30,
                'weight' => 0.240,
                'category' => 'smartphones',
                'brand' => 'Apple',
            ],
            [
                'name' => 'Xiaomi Redmi Note 14',
                'short_desc' => 'Budget smartphone with great features',
                'long_desc' => 'Xiaomi Redmi Note 14 offers excellent value with its high-resolution display, capable cameras, and long-lasting battery.',
                'base_price' => 3999000,
                'sale_price' => 3499000,
                'stock_quantity' => 100,
                'weight' => 0.195,
                'category' => 'smartphones',
                'brand' => 'Xiaomi',
            ],

            // Electronics - Laptops
            [
                'name' => 'MacBook Pro 16-inch M3',
                'short_desc' => 'Professional laptop for creatives',
                'long_desc' => 'MacBook Pro with M3 chip delivers exceptional performance for professionals. Features Liquid Retina XDR display and all-day battery life.',
                'base_price' => 32999000,
                'sale_price' => null,
                'stock_quantity' => 20,
                'weight' => 2.15,
                'category' => 'laptops',
                'brand' => 'Apple',
            ],
            [
                'name' => 'Dell XPS 15',
                'short_desc' => 'Powerful Windows laptop',
                'long_desc' => 'Dell XPS 15 with Intel Core i9 processor, NVIDIA graphics, and 4K OLED display. Perfect for work and entertainment.',
                'base_price' => 24999000,
                'sale_price' => 22999000,
                'stock_quantity' => 15,
                'weight' => 2.05,
                'category' => 'laptops',
                'brand' => 'Dell',
            ],

            // Fashion - Men's Clothing
            [
                'name' => "Levi's 511 Slim Jeans",
                'short_desc' => 'Classic slim fit jeans',
                'long_desc' => "Levi's 511 Slim Jeans offer a modern slim fit that's comfortable and stylish. Made from durable denim.",
                'base_price' => 899000,
                'sale_price' => 699000,
                'stock_quantity' => 75,
                'weight' => 0.5,
                'category' => 'mens-clothing',
                'brand' => "Levi's",
            ],
            [
                'name' => 'Nike Dri-FIT T-Shirt',
                'short_desc' => 'Moisture-wicking workout shirt',
                'long_desc' => 'Nike Dri-FIT technology moves sweat away from your skin for quicker evaporation, helping you stay dry and comfortable.',
                'base_price' => 349000,
                'sale_price' => null,
                'stock_quantity' => 120,
                'weight' => 0.2,
                'category' => 'mens-clothing',
                'brand' => 'Nike',
            ],

            // Fashion - Women's Clothing
            [
                'name' => 'Zara Floral Summer Dress',
                'short_desc' => 'Elegant floral print dress',
                'long_desc' => 'Beautiful floral print dress perfect for summer occasions. Made from lightweight and breathable fabric.',
                'base_price' => 599000,
                'sale_price' => 499000,
                'stock_quantity' => 60,
                'weight' => 0.3,
                'category' => 'womens-clothing',
                'brand' => 'Zara',
            ],
            [
                'name' => 'Uniqlo Ultra Light Down Jacket',
                'short_desc' => 'Lightweight warm jacket',
                'long_desc' => 'Ultra Light Down Jacket that packs into its own pouch. Perfect for travel and cold weather.',
                'base_price' => 799000,
                'sale_price' => 699000,
                'stock_quantity' => 45,
                'weight' => 0.4,
                'category' => 'womens-clothing',
                'brand' => 'Uniqlo',
            ],

            // Beauty & Health
            [
                'name' => "L'Oreal Revitalift Serum",
                'short_desc' => 'Anti-aging facial serum',
                'long_desc' => "L'Oreal Revitalift serum with Pro-Retinol helps reduce wrinkles and firm skin. Suitable for all skin types.",
                'base_price' => 249000,
                'sale_price' => 199000,
                'stock_quantity' => 200,
                'weight' => 0.1,
                'category' => 'skincare',
                'brand' => "L'Oreal",
            ],
            [
                'name' => 'Maybelline Superstay Lipstick',
                'short_desc' => 'Long-lasting matte lipstick',
                'long_desc' => 'Maybelline Superstay Matte Ink liquid lipstick delivers flawless matte finish that lasts up to 16 hours.',
                'base_price' => 129000,
                'sale_price' => 99000,
                'stock_quantity' => 150,
                'weight' => 0.05,
                'category' => 'makeup',
                'brand' => 'Maybelline',
            ],
        ];

        foreach ($products as $productData) {
            $category = $categories->where('slug', $productData['category'])->first();
            $brand = $brands->where('name', $productData['brand'])->first();
            $seller = $sellers->random();

            $product = Product::create([
                'seller_id' => $seller->id,
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'sku' => 'SKU' . Str::random(8),
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']) . '-' . Str::random(6),
                'short_desc' => $productData['short_desc'],
                'long_desc' => $productData['long_desc'],
                'is_active' => true,
                'type' => 'simple',
                'base_price' => $productData['base_price'],
                'sale_price' => $productData['sale_price'],
                'stock_quantity' => $productData['stock_quantity'],
                'weight' => $productData['weight'],
                'dimensions' => [
                    'length' => rand(10, 50),
                    'width' => rand(5, 30),
                    'height' => rand(1, 10)
                ],
                'attributes' => [
                    'color' => ['Black', 'White', 'Blue'],
                    'size' => ['S', 'M', 'L', 'XL']
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=500&h=500&fit=crop',
                    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&h=500&fit=crop',
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&h=500&fit=crop'
                ],
            ]);

            // Create variants for some products
            if (in_array($productData['category'], ['smartphones', 'laptops'])) {
                $this->createProductVariants($product);
            }
        }

        $this->command->info('Products seeded successfully!');
    }

    private function createProductVariants(Product $product)
    {
        $variants = [
            [
                'variant_name' => '128GB Black',
                'price_diff' => 0,
                'stock_quantity' => $product->stock_quantity / 2,
                'attributes' => ['storage' => '128GB', 'color' => 'Black'],
            ],
            [
                'variant_name' => '256GB Black',
                'price_diff' => 1000000,
                'stock_quantity' => $product->stock_quantity / 3,
                'attributes' => ['storage' => '256GB', 'color' => 'Black'],
            ],
            [
                'variant_name' => '128GB Silver',
                'price_diff' => 0,
                'stock_quantity' => $product->stock_quantity / 4,
                'attributes' => ['storage' => '128GB', 'color' => 'Silver'],
            ],
        ];

        foreach ($variants as $variantData) {
            ProductVariant::create([
                'product_id' => $product->id,
                'sku' => $product->sku . '-' . Str::random(4),
                'variant_name' => $variantData['variant_name'],
                'price_diff' => $variantData['price_diff'],
                'stock_quantity' => $variantData['stock_quantity'],
                'attributes' => $variantData['attributes'],
                'is_active' => true,
            ]);
        }
    }
}
