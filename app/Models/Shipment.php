<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'courier_id',
        'tracking_no',
        'status',
        'weight',
        'shipment_details',
        'shipped_at',
        'delivered_at',
        'delivery_notes'
    ];

    protected $casts = [
        'weight' => 'decimal:3',
        'shipment_details' => 'array',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime'
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeShipped($query)
    {
        return $query->where('status', 'shipped');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', 'in_transit');
    }

    // Methods
    public function markAsShipped()
    {
        $this->update([
            'status' => 'shipped',
            'shipped_at' => now()
        ]);
    }

    public function markAsDelivered()
    {
        $this->update([
            'status' => 'delivered',
            'delivered_at' => now()
        ]);
    }

    public function isDelivered()
    {
        return $this->status === 'delivered';
    }

    public function getTrackingUrlAttribute()
    {
        $courier = $this->courier;
        $baseUrl = $courier->tracking_url ?? '';

        return $baseUrl ? str_replace('{tracking_no}', $this->tracking_no, $baseUrl) : null;
    }

    public function getEstimatedDeliveryAttribute()
    {
        if ($this->shipped_at && $this->shipment_details) {
            $days = $this->shipment_details['estimated_days'] ?? 3;
            return $this->shipped_at->addDays($days);
        }

        return null;
    }
}
