<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'discount_percentage',
        'start_time',
        'end_time',
        'is_active'
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function products()
    {
        return $this->belongsToMany(Product::class, 'flash_sale_products')
                    ->withPivot('stock_quantity', 'sold_quantity')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('start_time', '<=', now())
                    ->where('end_time', '>=', now());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', now());
    }

    // Methods
    public function isActive()
    {
        return $this->is_active &&
               now()->between($this->start_time, $this->end_time);
    }

    public function getRemainingTimeAttribute()
    {
        if (!$this->isActive()) {
            return 0;
        }

        return $this->end_time->diffInSeconds(now());
    }

    public function getProgressPercentageAttribute()
    {
        $totalProducts = $this->products->sum('pivot.stock_quantity');
        $soldProducts = $this->products->sum('pivot.sold_quantity');

        return $totalProducts > 0 ? ($soldProducts / $totalProducts) * 100 : 0;
    }

    public function addProduct($productId, $stockQuantity)
    {
        $this->products()->attach($productId, [
            'stock_quantity' => $stockQuantity,
            'sold_quantity' => 0
        ]);
    }
}
