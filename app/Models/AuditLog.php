<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_id',
        'actor_type',
        'action',
        'object_type',
        'object_id',
        'old_values',
        'new_values',
        'meta',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'meta' => 'array'
    ];

    // Relationships
    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    // Scopes
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByActor($query, $actorId)
    {
        return $query->where('actor_id', $actorId);
    }

    public function scopeByObject($query, $objectType, $objectId = null)
    {
        $query = $query->where('object_type', $objectType);

        if ($objectId) {
            $query->where('object_id', $objectId);
        }

        return $query;
    }

    // Methods
    public function getDescriptionAttribute()
    {
        return "{$this->actor_type} {$this->action} {$this->object_type} #{$this->object_id}";
    }

    public function hasChanges()
    {
        return !empty($this->old_values) || !empty($this->new_values);
    }

    public function getChangesSummaryAttribute()
    {
        if (!$this->hasChanges()) {
            return 'No changes';
        }

        $changes = [];

        if ($this->old_values) {
            foreach ($this->old_values as $key => $oldValue) {
                $newValue = $this->new_values[$key] ?? null;
                $changes[] = "{$key}: {$oldValue} → {$newValue}";
            }
        }

        return implode(', ', $changes);
    }
}
