<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'variant_name',
        'price_diff',
        'stock_quantity',
        'attributes',
        'image',
        'weight',
        'dimensions',
        'is_active'
    ];

    protected $casts = [
        'price_diff' => 'decimal:2',
        'attributes' => 'array',
        'dimensions' => 'array',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    // Methods
    public function getFinalPriceAttribute()
    {
        return $this->product->base_price + $this->price_diff;
    }

    public function decreaseStock($quantity)
    {
        $this->decrement('stock_quantity', $quantity);
    }

    public function increaseStock($quantity)
    {
        $this->increment('stock_quantity', $quantity);
    }

    public function getAttributesDisplayAttribute()
    {
        if (!$this->attributes) {
            return '';
        }

        return collect($this->attributes)->map(function ($value, $key) {
            return ucfirst($key) . ': ' . $value;
        })->implode(', ');
    }
}
