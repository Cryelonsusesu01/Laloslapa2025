<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_id',
        'amount',
        'reason',
        'status',
        'admin_notes',
        'processed_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime'
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    // Scopes
    public function scopeRequested($query)
    {
        return $query->where('status', 'requested');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }

    // Methods
    public function approve($adminNotes = null)
    {
        $this->update([
            'status' => 'approved',
            'admin_notes' => $adminNotes
        ]);
    }

    public function reject($adminNotes = null)
    {
        $this->update([
            'status' => 'rejected',
            'admin_notes' => $adminNotes
        ]);
    }

    public function process()
    {
        $this->update([
            'status' => 'processed',
            'processed_at' => now()
        ]);
    }

    public function canBeProcessed()
    {
        return $this->status === 'approved';
    }

    public function getRefundableAmountAttribute()
    {
        $alreadyRefunded = $this->order->refunds()
            ->where('status', 'processed')
            ->sum('amount');

        return $this->order->total_amount - $alreadyRefunded;
    }
}
