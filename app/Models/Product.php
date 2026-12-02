<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'unit',
        'price',
        'wholesale_min_qty',
        'wholesale_price',
        'stock',
        'image',
        'description',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price' => 'integer',
        'wholesale_min_qty' => 'integer',
        'wholesale_price' => 'integer',
        'stock' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
