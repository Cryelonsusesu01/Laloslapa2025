<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiIntegration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'is_active',
        'credentials',
        'config',
        'webhook_url'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'credentials' => 'array',
        'config' => 'array'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopePaymentGateways($query)
    {
        return $query->where('type', 'payment');
    }

    public function scopeShippingProviders($query)
    {
        return $query->where('type', 'shipping');
    }

    // Methods
    public function getCredential($key, $default = null)
    {
        return $this->credentials[$key] ?? $default;
    }

    public function getConfig($key, $default = null)
    {
        return $this->config[$key] ?? $default;
    }

    public function testConnection()
    {
        // Implementation depends on the integration type
        switch ($this->type) {
            case 'payment':
                return $this->testPaymentConnection();
            case 'shipping':
                return $this->testShippingConnection();
            default:
                return false;
        }
    }

    private function testPaymentConnection()
    {
        // Test payment gateway connection
        // This would be implemented based on the specific payment provider
        return true;
    }

    private function testShippingConnection()
    {
        // Test shipping provider connection
        // This would be implemented based on the specific shipping provider
        return true;
    }
}
