<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'budget',
        'rules',
        'start_date',
        'end_date',
        'is_active'
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'rules' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('end_date', '<', now());
    }

    // Methods
    public function getRedeemedVouchersCountAttribute()
    {
        return $this->vouchers()->where('redeemed', true)->count();
    }

    public function getTotalVouchersCountAttribute()
    {
        return $this->vouchers()->count();
    }

    public function getRedemptionRateAttribute()
    {
        $total = $this->total_vouchers_count;
        $redeemed = $this->redeemed_vouchers_count;

        return $total > 0 ? ($redeemed / $total) * 100 : 0;
    }

    public function isActive()
    {
        return $this->is_active &&
               now()->between($this->start_date, $this->end_date);
    }
}
