<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'is_required',
        'options',
        'sort_order'
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'options' => 'array'
    ];

    // Relationships
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_attributes');
    }

    public function values()
    {
        return $this->hasMany(ProductAttributeValue::class, 'attribute_id');
    }

    // Methods
    public function getOptionsListAttribute()
    {
        return $this->options ? implode(', ', $this->options) : '';
    }

    public function isUsedInProducts()
    {
        return $this->values()->exists();
    }
}
