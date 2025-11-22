<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'campaign_id',
        'redeemed',
        'redeemed_at'
    ];

    protected $casts = [
        'redeemed' => 'boolean',
        'redeemed_at' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    // Scopes
    public function scopeRedeemed($query)
    {
        return $query->where('redeemed', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('redeemed', false);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Methods
    public function redeem()
    {
        $this->update([
            'redeemed' => true,
            'redeemed_at' => now()
        ]);
    }

    public function isExpired()
    {
        return $this->campaign->end_date < now();
    }

    public function isValid()
    {
        return !$this->redeemed && !$this->isExpired();
    }
}
