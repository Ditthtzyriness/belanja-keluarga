<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroceryCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'monthly_budget',
    ];

    protected $casts = [
        'monthly_budget' => 'integer',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(GroceryItem::class, 'category_id');
    }
}
