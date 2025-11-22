<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'data',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Methods
    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }
    }

    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null
        ]);
    }

    public function getNotificationIconAttribute()
    {
        $icons = [
            'order' => 'fas fa-shopping-bag',
            'payment' => 'fas fa-credit-card',
            'shipping' => 'fas fa-truck',
            'promotion' => 'fas fa-bullhorn',
            'system' => 'fas fa-cog'
        ];

        return $icons[$this->type] ?? 'fas fa-bell';
    }

    public function getNotificationColorAttribute()
    {
        $colors = [
            'order' => 'primary',
            'payment' => 'success',
            'shipping' => 'info',
            'promotion' => 'warning',
            'system' => 'secondary'
        ];

        return $colors[$this->type] ?? 'secondary';
    }
}
