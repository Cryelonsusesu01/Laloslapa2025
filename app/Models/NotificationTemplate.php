<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'subject',
        'template',
        'variables',
        'is_active'
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean'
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

    // Methods
    public function parseTemplate($data = [])
    {
        $template = $this->template;

        foreach ($data as $key => $value) {
            $template = str_replace("{{{$key}}}", $value, $template);
        }

        return $template;
    }

    public function parseSubject($data = [])
    {
        $subject = $this->subject;

        foreach ($data as $key => $value) {
            $subject = str_replace("{{{$key}}}", $value, $subject);
        }

        return $subject;
    }

    public function getAvailableVariablesAttribute()
    {
        $defaultVariables = [
            'user_name',
            'user_email',
            'order_number',
            'order_total',
            'product_name',
            'seller_name',
            'tracking_number',
            'store_name',
            'support_email'
        ];

        return array_merge($defaultVariables, $this->variables ?? []);
    }
}
