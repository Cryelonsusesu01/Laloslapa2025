<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'seller_id',
        'commission_rate',
        'commission_amount',
        'marketplace_fee',
        'status'
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'marketplace_fee' => 'decimal:2'
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    // Scopes
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeUnpaid($query)
    {
        return $query->where('status', 'unpaid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Methods
    public function markAsPaid()
    {
        $this->update(['status' => 'paid']);
    }

    public function markAsUnpaid()
    {
        $this->update(['status' => 'unpaid']);
    }

    public function getSellerEarningsAttribute()
    {
        return $this->order->total_amount - $this->commission_amount - $this->marketplace_fee;
    }

    public function calculateCommission($orderAmount)
    {
        $commission = ($orderAmount * $this->commission_rate) / 100;
        $marketplaceFee = ($orderAmount * 1) / 100; // 1% marketplace fee

        return [
            'commission' => $commission,
            'marketplace_fee' => $marketplaceFee
        ];
    }
}
