<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'loyalty_points',
        'total_orders',
        'total_spent',
        'last_order_at',
        'preferences'
    ];

    protected $casts = [
        'loyalty_points' => 'integer',
        'total_orders' => 'integer',
        'total_spent' => 'decimal:2',
        'last_order_at' => 'datetime',
        'preferences' => 'array'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id', 'user_id');
    }

    public function addresses()
    {
        return $this->hasMany(UserAddress::class, 'user_id', 'user_id');
    }

    // Methods
    public function getLoyaltyTierAttribute()
    {
        if ($this->total_spent >= 5000000) {
            return 'Gold';
        } elseif ($this->total_spent >= 1000000) {
            return 'Silver';
        } else {
            return 'Bronze';
        }
    }

    public function addLoyaltyPoints($points, $reason)
    {
        $this->increment('loyalty_points', $points);

        LoyaltyPoint::create([
            'user_id' => $this->user_id,
            'points' => $points,
            'reason' => $reason,
            'expires_at' => now()->addYear()
        ]);
    }

    public function getAverageOrderValueAttribute()
    {
        return $this->total_orders > 0 ? $this->total_spent / $this->total_orders : 0;
    }
}
