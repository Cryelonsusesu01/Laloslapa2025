<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding brands...');

        $brands = [
            [
                'name' => 'Samsung',
                'slug' => 'samsung',
                'description' => 'Leading electronics and smartphone manufacturer',
                'logo' => 'brands/samsung.png',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Apple',
                'slug' => 'apple',
                'description' => 'Premium technology and innovation company',
                'logo' => 'brands/apple.png',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Xiaomi',
                'slug' => 'xiaomi',
                'description' => 'Affordable smartphones and smart devices',
                'logo' => 'brands/xiaomi.png',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Nike',
                'slug' => 'nike',
                'description' => 'World leader in athletic footwear and apparel',
                'logo' => 'brands/nike.png',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Adidas',
                'slug' => 'adidas',
                'description' => 'Sportswear manufacturer and lifestyle brand',
                'logo' => 'brands/adidas.png',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Zara',
                'slug' => 'zara',
                'description' => 'Spanish fast fashion clothing brand',
                'logo' => 'brands/zara.png',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Uniqlo',
                'slug' => 'uniqlo',
                'description' => 'Japanese casual wear designer and retailer',
                'logo' => 'brands/uniqlo.png',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => "Levi's",
                'slug' => 'levis',
                'description' => 'American clothing company known for denim jeans',
                'logo' => 'brands/levis.png',
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Sony',
                'slug' => 'sony',
                'description' => 'Japanese multinational electronics corporation',
                'logo' => 'brands/sony.png',
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'LG',
                'slug' => 'lg',
                'description' => 'South Korean electronics company',
                'logo' => 'brands/lg.png',
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'name' => 'Philips',
                'slug' => 'philips',
                'description' => 'Dutch technology company focused on healthcare',
                'logo' => 'brands/philips.png',
                'is_active' => true,
                'sort_order' => 11,
            ],
            [
                'name' => 'Dell',
                'slug' => 'dell',
                'description' => 'American technology company that develops computers',
                'logo' => 'brands/dell.png',
                'is_active' => true,
                'sort_order' => 12,
            ],
            [
                'name' => "L'Oreal",
                'slug' => 'loreal',
                'description' => 'French personal care company',
                'logo' => 'brands/loreal.png',
                'is_active' => true,
                'sort_order' => 13,
            ],
            [
                'name' => 'Maybelline',
                'slug' => 'maybelline',
                'description' => 'American cosmetics brand',
                'logo' => 'brands/maybelline.png',
                'is_active' => true,
                'sort_order' => 14,
            ],
            [
                'name' => 'Nivea',
                'slug' => 'nivea',
                'description' => 'German personal care brand',
                'logo' => 'brands/nivea.png',
                'is_active' => true,
                'sort_order' => 15,
            ],
        ];

        foreach ($brands as $brandData) {
            Brand::create($brandData);
        }

        $this->command->info('Brands seeded successfully!');
    }
}
