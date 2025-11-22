<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;
use App\Models\ApiIntegration;

class SystemSettingSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding system settings...');

        $settings = [
            // General Settings
            [
                'key' => 'general.site_name',
                'value' => 'Ecommerce Store',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Website name'
            ],
            [
                'key' => 'general.site_description',
                'value' => 'Your one-stop online shopping destination',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Website description'
            ],
            [
                'key' => 'general.site_email',
                'value' => 'info@ecommerce.com',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Default email address'
            ],
            [
                'key' => 'general.site_phone',
                'value' => '+628123456789',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Customer service phone'
            ],
            [
                'key' => 'general.currency',
                'value' => 'IDR',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Default currency'
            ],
            [
                'key' => 'general.timezone',
                'value' => 'Asia/Jakarta',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Default timezone'
            ],

            // Store Information
            [
                'key' => 'store.name',
                'value' => 'Ecommerce Store Indonesia',
                'type' => 'string',
                'group' => 'store',
                'description' => 'Store name'
            ],
            [
                'key' => 'store.address',
                'value' => 'Jl. Sudirman No. 123, Jakarta',
                'type' => 'string',
                'group' => 'store',
                'description' => 'Store address'
            ],
            [
                'key' => 'store.city',
                'value' => 'Jakarta',
                'type' => 'string',
                'group' => 'store',
                'description' => 'Store city'
            ],
            [
                'key' => 'store.postal_code',
                'value' => '10220',
                'type' => 'string',
                'group' => 'store',
                'description' => 'Postal code'
            ],

            // Payment Settings
            [
                'key' => 'payment.default_gateway',
                'value' => 'midtrans',
                'type' => 'string',
                'group' => 'payment',
                'description' => 'Default payment gateway'
            ],
            [
                'key' => 'payment.auto_cancel_minutes',
                'value' => '1440',
                'type' => 'integer',
                'group' => 'payment',
                'description' => 'Auto-cancel unpaid orders after X minutes'
            ],
            [
                'key' => 'payment.currency',
                'value' => 'IDR',
                'type' => 'string',
                'group' => 'payment',
                'description' => 'Payment currency'
            ],

            // Shipping Settings
            [
                'key' => 'shipping.default_courier',
                'value' => 'jne',
                'type' => 'string',
                'group' => 'shipping',
                'description' => 'Default shipping courier'
            ],
            [
                'key' => 'shipping.free_shipping_minimum',
                'value' => '500000',
                'type' => 'integer',
                'group' => 'shipping',
                'description' => 'Minimum order amount for free shipping'
            ],
            [
                'key' => 'shipping.auto_complete_days',
                'value' => '3',
                'type' => 'integer',
                'group' => 'shipping',
                'description' => 'Auto-complete orders after X days of delivery'
            ],

            // Notification Settings
            [
                'key' => 'notifications.email.enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'notifications',
                'description' => 'Enable email notifications'
            ],
            [
                'key' => 'notifications.sms.enabled',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'notifications',
                'description' => 'Enable SMS notifications'
            ],
            [
                'key' => 'notifications.push.enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'notifications',
                'description' => 'Enable push notifications'
            ],
            [
                'key' => 'notifications.types.order',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'notifications',
                'description' => 'Enable order notifications'
            ],
            [
                'key' => 'notifications.types.payment',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'notifications',
                'description' => 'Enable payment notifications'
            ],

            // SEO Settings
            [
                'key' => 'seo.meta_title',
                'value' => 'Ecommerce Store - Online Shopping',
                'type' => 'string',
                'group' => 'seo',
                'description' => 'Default meta title'
            ],
            [
                'key' => 'seo.meta_description',
                'value' => 'Shop online for electronics, fashion, home goods and more',
                'type' => 'string',
                'group' => 'seo',
                'description' => 'Default meta description'
            ],
            [
                'key' => 'seo.meta_keywords',
                'value' => 'online shopping, ecommerce, electronics, fashion',
                'type' => 'string',
                'group' => 'seo',
                'description' => 'Default meta keywords'
            ],

            // Social Media
            [
                'key' => 'social.facebook',
                'value' => 'https://facebook.com/ecommerce',
                'type' => 'string',
                'group' => 'social',
                'description' => 'Facebook page URL'
            ],
            [
                'key' => 'social.instagram',
                'value' => 'https://instagram.com/ecommerce',
                'type' => 'string',
                'group' => 'social',
                'description' => 'Instagram profile URL'
            ],
            [
                'key' => 'social.twitter',
                'value' => 'https://twitter.com/ecommerce',
                'type' => 'string',
                'group' => 'social',
                'description' => 'Twitter profile URL'
            ],

            // Maintenance
            [
                'key' => 'maintenance.mode',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'maintenance',
                'description' => 'Maintenance mode status'
            ],
            [
                'key' => 'maintenance.message',
                'value' => 'Website is under maintenance. Please check back later.',
                'type' => 'string',
                'group' => 'maintenance',
                'description' => 'Maintenance mode message'
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::create($setting);
        }

        // Create API integrations
        $this->createApiIntegrations();

        $this->command->info('System settings seeded successfully!');
    }

    private function createApiIntegrations()
    {
        $integrations = [
            [
                'name' => 'Midtrans',
                'type' => 'payment',
                'is_active' => true,
                'credentials' => [
                    'server_key' => 'your-server-key',
                    'client_key' => 'your-client-key',
                    'is_production' => false
                ],
                'config' => [
                    'sanitize' => true,
                    '3ds' => true
                ]
            ],
            [
                'name' => 'RajaOngkir',
                'type' => 'shipping',
                'is_active' => true,
                'credentials' => [
                    'api_key' => 'your-api-key',
                    'account_type' => 'starter'
                ],
                'config' => [
                    'timeout' => 30,
                    'retry_attempts' => 3
                ]
            ],
            [
                'name' => 'Twilio',
                'type' => 'sms',
                'is_active' => false,
                'credentials' => [
                    'account_sid' => 'your-account-sid',
                    'auth_token' => 'your-auth-token',
                    'phone_number' => '+1234567890'
                ]
            ],
        ];

        foreach ($integrations as $integration) {
            ApiIntegration::create($integration);
        }
    }
}
