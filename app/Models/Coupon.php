<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'usage_limit_total',
        'usage_limit_per_user',
        'used_count',
        'valid_from',
        'valid_to',
        'enabled'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'used_count' => 'integer',
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
        'enabled' => 'boolean'
    ];

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class, 'coupon_code', 'code');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('enabled', true)
                    ->where('valid_from', '<=', now())
                    ->where('valid_to', '>=', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('valid_to', '<', now());
    }

    public function scopeAvailable($query)
    {
        return $query->active()
                    ->where(function($q) {
                        $q->whereNull('usage_limit_total')
                          ->orWhereRaw('used_count < usage_limit_total');
                    });
    }

    // Methods
    public function isValid()
    {
        if (!$this->enabled) {
            return false;
        }

        if (now()->lt($this->valid_from) || now()->gt($this->valid_to)) {
            return false;
        }

        if ($this->usage_limit_total && $this->used_count >= $this->usage_limit_total) {
            return false;
        }

        return true;
    }

    public function calculateDiscount($orderAmount)
    {
        if ($orderAmount < $this->min_order_amount) {
            return 0;
        }

        if ($this->type === 'percentage') {
            return ($orderAmount * $this->value) / 100;
        }

        return min($this->value, $orderAmount);
    }

    public function incrementUsage()
    {
        $this->increment('used_count');
    }

    public function getRemainingUsesAttribute()
    {
        if (!$this->usage_limit_total) {
            return null;
        }

        return max(0, $this->usage_limit_total - $this->used_count);
    }
}
