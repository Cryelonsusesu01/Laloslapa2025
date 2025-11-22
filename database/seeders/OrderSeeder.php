<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipment;
use App\Models\Review;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Courier;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding orders...');

        $buyers = User::where('role', 'buyer')->get();
        $products = Product::with('seller')->get();
        $couriers = Courier::all();

        // Create orders for the last 90 days
        for ($i = 0; $i < 200; $i++) {
            $buyer = $buyers->random();
            $orderDate = now()->subDays(rand(0, 90));

            // Select 1-5 random products for this order
            $orderProducts = $products->random(rand(1, 5));
            $totalAmount = 0;
            $orderItems = [];

            foreach ($orderProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->sale_price ?? $product->base_price;

                // Check if product has variants
                $variant = null;
                if ($product->variants()->count() > 0 && rand(0, 1)) {
                    $variant = $product->variants()->inRandomOrder()->first();
                    $unitPrice += $variant->price_diff;
                }

                $subtotal = $unitPrice * $quantity;
                $totalAmount += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'product_snapshot' => [
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'variant_name' => $variant?->variant_name,
                    ]
                ];
            }

            // Add shipping cost
            $shippingCost = rand(15000, 50000);
            $totalAmount += $shippingCost;

            // Determine order status based on date
            $status = $this->getOrderStatus($orderDate);

            $order = Order::create([
                'order_no' => 'ORD' . $orderDate->format('Ymd') . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'user_id' => $buyer->id,
                'seller_id' => $orderProducts->first()->seller_id,
                'subtotal_amount' => $totalAmount - $shippingCost,
                'shipping_amount' => $shippingCost,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => $totalAmount,
                'status' => $status,
                'payment_method' => collect(['bank_transfer', 'credit_card', 'e_wallet', 'cod'])->random(),
                'currency' => 'IDR',
                'shipping_address' => [
                    'name' => $buyer->name,
                    'phone' => $buyer->phone,
                    'address' => 'Jl. Sudirman No. ' . rand(1, 100) . ', Jakarta',
                    'city' => 'Jakarta',
                    'province' => 'DKI Jakarta',
                    'postal_code' => '10' . rand(100, 999),
                ],
                'billing_address' => [
                    'name' => $buyer->name,
                    'phone' => $buyer->phone,
                    'address' => 'Jl. Sudirman No. ' . rand(1, 100) . ', Jakarta',
                    'city' => 'Jakarta',
                    'province' => 'DKI Jakarta',
                    'postal_code' => '10' . rand(100, 999),
                ],
                'customer_notes' => rand(0, 2) ? 'Please handle with care' : null,
                'placed_at' => $orderDate,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            // Create order items
            foreach ($orderItems as $itemData) {
                OrderItem::create(array_merge($itemData, ['order_id' => $order->id]));
            }

            // Create payment if order is not cancelled
            if (!in_array($status, ['cancelled'])) {
                $paymentStatus = $this->getPaymentStatus($status, $orderDate);
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $totalAmount,
                    'payment_method' => $order->payment_method,
                    'status' => $paymentStatus,
                    'transaction_id' => 'TXN' . Str::random(10),
                    'payment_date' => $paymentStatus === 'completed' ? $orderDate->addMinutes(rand(5, 60)) : null,
                    'payment_details' => [
                        'bank' => 'BCA',
                        'account_number' => '1234567890',
                        'account_name' => 'PT Ecommerce Indonesia',
                    ],
                ]);
            }

            // Create shipment if order is processing or completed
            if (in_array($status, ['processing', 'shipped', 'completed'])) {
                $courier = $couriers->random();
                Shipment::create([
                    'order_id' => $order->id,
                    'courier_id' => $courier->id,
                    'tracking_number' => strtoupper(Str::random(12)),
                    'status' => $this->getShipmentStatus($status),
                    'shipping_cost' => $shippingCost,
                    'estimated_delivery' => $orderDate->addDays(rand(2, 7)),
                    'shipped_at' => in_array($status, ['shipped', 'completed']) ? $orderDate->addDay() : null,
                    'delivered_at' => $status === 'completed' ? $orderDate->addDays(rand(3, 8)) : null,
                ]);
            }

            // Create reviews for completed orders (50% chance)
            if ($status === 'completed' && rand(0, 1)) {
                foreach ($order->orderItems as $item) {
                    Review::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'user_id' => $buyer->id,
                        'rating' => rand(3, 5),
                        'comment' => collect([
                            'Produk bagus, sesuai deskripsi!',
                            'Pengiriman cepat, produk berkualitas.',
                            'Seller ramah dan responsif.',
                            'Barang sesuai ekspektasi, recommended!',
                            'Packaging rapi, produk original.',
                        ])->random(),
                        'is_verified' => true,
                        'created_at' => $orderDate->addDays(rand(1, 5)),
                    ]);
                }
            }

            // Create commissions for completed orders
            if ($status === 'completed') {
                foreach ($order->orderItems as $item) {
                    $seller = $item->product->seller;
                    $commissionRate = rand(5, 15); // 5-15%
                    $commissionAmount = ($item->subtotal * $commissionRate) / 100;
                    $marketplaceFee = $commissionAmount * 0.1; // 10% of commission

                    Commission::create([
                        'order_id' => $order->id,
                        'seller_id' => $seller->id,
                        'order_item_id' => $item->id,
                        'commission_rate' => $commissionRate,
                        'commission_amount' => $commissionAmount,
                        'marketplace_fee' => $marketplaceFee,
                        'status' => 'paid',
                        'paid_at' => $orderDate->addDays(rand(7, 14)),
                    ]);
                }
            }
        }

        // Create some pending payouts
        $sellers = Seller::all();
        foreach ($sellers as $seller) {
            $pendingCommissions = $seller->commissions()->where('status', 'paid')->sum('commission_amount');
            if ($pendingCommissions > 100000) { // Only create payout if commission > 100k
                Payout::create([
                    'seller_id' => $seller->id,
                    'amount' => $pendingCommissions * 0.9, // 90% after fees
                    'payout_method' => 'bank_transfer',
                    'status' => collect(['pending', 'processing', 'completed'])->random(),
                    'requested_at' => now()->subDays(rand(1, 30)),
                    'processed_at' => rand(0, 1) ? now()->subDays(rand(0, 7)) : null,
                    'bank_details' => [
                        'bank_name' => $seller->bank_name,
                        'account_number' => $seller->bank_account,
                        'account_name' => $seller->bank_account_name,
                    ],
                ]);
            }
        }

        $this->command->info('Orders seeded successfully!');
    }

    private function getOrderStatus(Carbon $orderDate): string
    {
        $daysDiff = now()->diffInDays($orderDate);

        if ($daysDiff < 1) {
            return collect(['pending', 'processing'])->random();
        } elseif ($daysDiff < 3) {
            return collect(['pending', 'processing', 'shipped'])->random();
        } elseif ($daysDiff < 7) {
            return collect(['processing', 'shipped', 'completed'])->random();
        } else {
            $statuses = ['completed', 'completed', 'completed', 'cancelled'];
            return collect($statuses)->random();
        }
    }

    private function getPaymentStatus(string $orderStatus, Carbon $orderDate): string
    {
        if ($orderStatus === 'cancelled') {
            return 'failed';
        }

        $daysDiff = now()->diffInDays($orderDate);

        if ($daysDiff < 1) {
            return collect(['pending', 'completed'])->random();
        } else {
            return 'completed';
        }
    }

    private function getShipmentStatus(string $orderStatus): string
    {
        switch ($orderStatus) {
            case 'processing':
                return 'pending';
            case 'shipped':
                return 'in_transit';
            case 'completed':
                return 'delivered';
            default:
                return 'pending';
        }
    }
}
