<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'template',
        'is_active',
        'show_in_footer',
        'show_in_header',
        'sort_order',
        'meta'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_footer' => 'boolean',
        'show_in_header' => 'boolean',
        'meta' => 'array'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFooter($query)
    {
        return $query->where('show_in_footer', true)->orderBy('sort_order');
    }

    public function scopeHeader($query)
    {
        return $query->where('show_in_header', true)->orderBy('sort_order');
    }

    // Methods
    public function getUrlAttribute()
    {
        return route('page.show', $this->slug);
    }

    public function isVisible()
    {
        return $this->is_active;
    }
}
