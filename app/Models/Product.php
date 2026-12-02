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
        'sku',
        'barcode',
        'unit',
        'cost_price',
        'price',
        'wholesale_min_qty',
        'wholesale_price',
        'stock',
        'min_stock',
        'image',
        'description',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'cost_price' => 'integer',
        'price' => 'integer',
        'wholesale_min_qty' => 'integer',
        'wholesale_price' => 'integer',
        'stock' => 'integer',
        'min_stock' => 'integer',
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

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
