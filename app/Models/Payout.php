<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'amount',
        'status',
        'payout_method',
        'details',
        'notes',
        'requested_at',
        'processed_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'details' => 'array',
        'requested_at' => 'datetime',
        'processed_at' => 'datetime'
    ];

    // Relationships
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('requested_at', '>=', now()->subDays($days));
    }

    // Methods
    public function markAsProcessing()
    {
        $this->update(['status' => 'processing']);
    }

    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'processed_at' => now()
        ]);
    }

    public function markAsFailed()
    {
        $this->update(['status' => 'failed']);
    }

    public function canBeProcessed()
    {
        return $this->status === 'pending';
    }

    public function getBankAccountAttribute()
    {
        return $this->details['bank_account'] ?? null;
    }

    public function getBankNameAttribute()
    {
        return $this->details['bank_name'] ?? null;
    }
}
