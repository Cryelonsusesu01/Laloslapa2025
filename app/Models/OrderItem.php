<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'seller_id',
        'price',
        'quantity',
        'total_price',
        'tax_amount',
        'discount_amount',
        'product_snapshot'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'product_snapshot' => 'array'
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    // Methods
    public function getSubtotalAttribute()
    {
        return $this->price * $this->quantity;
    }

    public function getProductNameAttribute()
    {
        return $this->product_snapshot['name'] ?? $this->product->name;
    }

    public function getVariantNameAttribute()
    {
        return $this->product_snapshot['variant_name'] ?? $this->variant?->variant_name;
    }
}
