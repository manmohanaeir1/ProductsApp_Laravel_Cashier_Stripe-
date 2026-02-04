<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'currency',
        'price_cents',
        'interval',
        'interval_count',
        'features',
        'sort_order',
        'is_active',
        'is_featured',
        'stripe_product_id',
        'stripe_price_id',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'bool',
        'is_featured' => 'bool',
        'price_cents' => 'int',
        'interval_count' => 'int',
        'sort_order' => 'int',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}

