<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\ProductAttribute;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding categories...');

        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Electronic devices and accessories',
                'children' => [
                    [
                        'name' => 'Smartphones',
                        'slug' => 'smartphones',
                        'description' => 'Latest smartphones and mobile devices',
                    ],
                    [
                        'name' => 'Laptops',
                        'slug' => 'laptops',
                        'description' => 'Laptops and notebooks for work and gaming',
                    ],
                    [
                        'name' => 'Tablets',
                        'slug' => 'tablets',
                        'description' => 'Tablets and iPad devices',
                    ],
                    [
                        'name' => 'Accessories',
                        'slug' => 'electronics-accessories',
                        'description' => 'Phone cases, chargers, and other accessories',
                    ],
                ]
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Clothing and fashion items',
                'children' => [
                    [
                        'name' => "Men's Clothing",
                        'slug' => 'mens-clothing',
                        'description' => 'Clothing for men',
                    ],
                    [
                        'name' => "Women's Clothing",
                        'slug' => 'womens-clothing',
                        'description' => 'Clothing for women',
                    ],
                    [
                        'name' => 'Shoes',
                        'slug' => 'shoes',
                        'description' => 'Footwear for all occasions',
                    ],
                    [
                        'name' => 'Bags',
                        'slug' => 'bags',
                        'description' => 'Handbags, backpacks, and luggage',
                    ],
                ]
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'description' => 'Home furniture and decor',
                'children' => [
                    [
                        'name' => 'Furniture',
                        'slug' => 'furniture',
                        'description' => 'Home and office furniture',
                    ],
                    [
                        'name' => 'Kitchen',
                        'slug' => 'kitchen',
                        'description' => 'Kitchen appliances and utensils',
                    ],
                    [
                        'name' => 'Home Decor',
                        'slug' => 'home-decor',
                        'description' => 'Home decoration items',
                    ],
                ]
            ],
            [
                'name' => 'Beauty & Health',
                'slug' => 'beauty-health',
                'description' => 'Beauty products and health supplements',
                'children' => [
                    [
                        'name' => 'Skincare',
                        'slug' => 'skincare',
                        'description' => 'Facial and body skincare products',
                    ],
                    [
                        'name' => 'Makeup',
                        'slug' => 'makeup',
                        'description' => 'Cosmetics and makeup products',
                    ],
                    [
                        'name' => 'Fragrances',
                        'slug' => 'fragrances',
                        'description' => 'Perfumes and colognes',
                    ],
                    [
                        'name' => 'Health Supplements',
                        'slug' => 'health-supplements',
                        'description' => 'Vitamins and health supplements',
                    ],
                ]
            ],
        ];

        foreach ($categories as $categoryData) {
            $parent = Category::create([
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
                'description' => $categoryData['description'],
                'is_active' => true,
                'sort_order' => 1,
            ]);

            foreach ($categoryData['children'] as $childData) {
                Category::create([
                    'parent_id' => $parent->id,
                    'name' => $childData['name'],
                    'slug' => $childData['slug'],
                    'description' => $childData['description'],
                    'is_active' => true,
                    'sort_order' => 1,
                ]);
            }
        }

        // Create product attributes
        $this->createProductAttributes();

        $this->command->info('Categories and attributes seeded successfully!');
    }

    private function createProductAttributes()
    {
        $attributes = [
            [
                'name' => 'Color',
                'slug' => 'color',
                'type' => 'color',
                'is_required' => false,
                'options' => ['Red', 'Blue', 'Green', 'Black', 'White', 'Silver', 'Gold'],
            ],
            [
                'name' => 'Size',
                'slug' => 'size',
                'type' => 'select',
                'is_required' => true,
                'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
            ],
            [
                'name' => 'Storage Capacity',
                'slug' => 'storage-capacity',
                'type' => 'select',
                'is_required' => true,
                'options' => ['64GB', '128GB', '256GB', '512GB', '1TB'],
            ],
            [
                'name' => 'RAM',
                'slug' => 'ram',
                'type' => 'select',
                'is_required' => false,
                'options' => ['4GB', '8GB', '16GB', '32GB'],
            ],
            [
                'name' => 'Screen Size',
                'slug' => 'screen-size',
                'type' => 'text',
                'is_required' => false,
                'options' => null,
            ],
            [
                'name' => 'Material',
                'slug' => 'material',
                'type' => 'select',
                'is_required' => false,
                'options' => ['Cotton', 'Polyester', 'Leather', 'Silk', 'Denim'],
            ],
        ];

        foreach ($attributes as $attributeData) {
            ProductAttribute::create($attributeData);
        }
    }
}
