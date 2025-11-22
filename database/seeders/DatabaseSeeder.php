<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Clear all tables
        $this->command->info('Clearing existing data...');
        $this->clearDatabase();

        $this->command->info('Seeding database...');

        // Seed in order to maintain foreign key constraints
        $this->call([
            SystemSettingSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            // Additional seeders can be added here
        ]);

        $this->command->info('Database seeded successfully!');
    }

    private function clearDatabase()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // List all tables to truncate
        $tables = [
            'users',
            'sellers',
            'buyers',
            'admins',
            'categories',
            'brands',
            'products',
            'product_variants',
            'product_attributes',
            'product_attribute_values',
            'orders',
            'order_items',
            'payments',
            'refunds',
            'shipments',
            'couriers',
            'reviews',
            'commissions',
            'payouts',
            'coupons',
            'vouchers',
            'campaigns',
            'banners',
            'flash_sales',
            'flash_sale_products',
            'tickets',
            'ticket_replies',
            'chats',
            'messages',
            'articles',
            'pages',
            'faqs',
            'notifications',
            'notification_templates',
            'audit_logs',
            'system_settings',
            'api_integrations',
            'carts',
        ];

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->command->info("Truncated table: {$table}");
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
