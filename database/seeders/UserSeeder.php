<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Seller;
use App\Models\Buyer;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding users...');

        // Create Super Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@ecommerce.com'],
            [
                'name' => 'Super Admin',
                'phone' => '+628111111111',
                'password_hash' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        Admin::create([
            'user_id' => $superAdmin->id,
            'department' => 'IT',
            'position' => 'Super Admin',
            'permissions' => ['*'],
            'last_login_at' => now(),
        ]);

        // Create Additional Admins
        $adminUsers = [
            [
                'name' => 'Manager User',
                'email' => 'manager@ecommerce.com',
                'role' => 'admin',
                'permissions' => ['users.view', 'users.create', 'users.edit']
            ],
            [
                'name' => 'Finance Manager',
                'email' => 'finance@ecommerce.com',
                'role' => 'admin',
                'permissions' => ['finance.view', 'orders.view', 'orders.edit']
            ],
        ];

        foreach ($adminUsers as $adminData) {
            $user = User::create([
                'name' => $adminData['name'],
                'email' => $adminData['email'],
                'phone' => '+628' . rand(100000000, 999999999),
                'password_hash' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            Admin::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'department' => 'Management',
                    'position' => $adminData['name'],
                    'permissions' => $adminData['permissions'],
                ]
            );
        }

        // Create Sellers
        $sellers = [
            [
                'name' => 'Toko Elektronik Maju',
                'email' => 'seller1@example.com',
                'shop_name' => 'Toko Elektronik Maju',
                'description' => 'Toko elektronik terpercaya dengan produk berkualitas',
            ],
            [
                'name' => 'Fashion Store',
                'email' => 'seller2@example.com',
                'shop_name' => 'Fashion Store Indonesia',
                'description' => 'Pusat fashion terkini dengan model terbaru',
            ],
            [
                'name' => 'Health & Beauty Shop',
                'email' => 'seller3@example.com',
                'shop_name' => 'Health & Beauty Shop',
                'description' => 'Produk kesehatan dan kecantikan original',
            ],
        ];

        foreach ($sellers as $sellerData) {
            $user = User::create([
                'name' => $sellerData['name'],
                'email' => $sellerData['email'],
                'phone' => '+628' . rand(100000000, 999999999),
                'password_hash' => Hash::make('password123'),
                'role' => 'seller',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            Seller::create([
                'user_id' => $user->id,
                'shop_name' => $sellerData['shop_name'],
                'slug' => \Illuminate\Support\Str::slug($sellerData['shop_name']),
                'description' => $sellerData['description'],
                'verified' => true,
                'rating_avg' => rand(40, 50) / 10,
                'total_sales' => rand(100, 1000),
                'balance' => rand(1000000, 5000000),
                'bank_name' => 'BCA',
                'bank_account' => rand(1000000000, 9999999999),
                'bank_account_name' => $sellerData['name'],
            ]);
        }

        // Create Buyers
        for ($i = 1; $i <= 50; $i++) {
            $user = User::create([
                'name' => 'Customer ' . $i,
                'email' => 'customer' . $i . '@example.com',
                'phone' => '+628' . rand(100000000, 999999999),
                'password_hash' => Hash::make('password123'),
                'role' => 'buyer',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            Buyer::create([
                'user_id' => $user->id,
                'loyalty_points' => rand(0, 500),
                'total_orders' => rand(0, 20),
                'total_spent' => rand(0, 5000000),
                'last_order_at' => rand(0, 1) ? now()->subDays(rand(1, 30)) : null,
            ]);
        }

        $this->command->info('Users seeded successfully!');
        $this->command->info('Super Admin: admin@ecommerce.com / password123');
        $this->command->info('Sample Seller: seller1@example.com / password123');
        $this->command->info('Sample Customer: customer1@example.com / password123');
    }
}
