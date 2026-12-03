<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroceryItem extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'quantity',
        'unit',
        'estimated_price',
        'is_purchased',
        'notes',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'quantity' => 'integer',
        'estimated_price' => 'integer',
        'is_purchased' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GroceryCategory::class, 'category_id');
    }

    public function getSubtotalAttribute(): int
    {
        return $this->quantity * $this->estimated_price;
    }
}
