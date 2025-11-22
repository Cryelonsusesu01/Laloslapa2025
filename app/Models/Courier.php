<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'api_config',
        'active',
        'base_cost',
        'service_types'
    ];

    protected $casts = [
        'api_config' => 'array',
        'active' => 'boolean',
        'base_cost' => 'decimal:2',
        'service_types' => 'array'
    ];

    // Relationships
    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    // Methods
    public function getTrackingUrlAttribute()
    {
        $config = $this->api_config;
        return $config['tracking_url'] ?? null;
    }

    public function getServiceTypesListAttribute()
    {
        return $this->service_types ? implode(', ', $this->service_types) : '';
    }

    public function calculateShippingCost($weight, $distance = null)
    {
        $baseCost = $this->base_cost;
        $costPerKg = $this->api_config['cost_per_kg'] ?? 5000;

        return $baseCost + ($weight * $costPerKg);
    }
}
