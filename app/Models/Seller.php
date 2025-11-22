<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_name',
        'slug',
        'description',
        'verified',
        'documents',
        'rating_avg',
        'total_sales',
        'balance',
        'bank_name',
        'bank_account',
        'bank_account_name'
    ];

    protected $casts = [
        'verified' => 'boolean',
        'documents' => 'array',
        'rating_avg' => 'decimal:2',
        'balance' => 'decimal:2'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    public function reviews()
    {
        return $this->hasManyThrough(Review::class, Product::class);
    }

    // Scopes
    public function scopeVerified($query)
    {
        return $query->where('verified', true);
    }

    public function scopeWithHighRating($query, $minRating = 4.0)
    {
        return $query->where('rating_avg', '>=', $minRating);
    }

    // Methods
    public function getTotalProductsAttribute()
    {
        return $this->products()->count();
    }

    public function getTotalEarningsAttribute()
    {
        return $this->commissions()->where('status', 'paid')->sum('commission_amount');
    }

    public function getPendingBalanceAttribute()
    {
        return $this->commissions()->where('status', 'unpaid')->sum('commission_amount');
    }
}
