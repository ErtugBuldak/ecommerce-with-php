<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'image_url',
        'price_cents',
        'rating_stars',
        'rating_count',
        'is_active',
    ];

    protected $casts = [
        'price_cents' => 'integer',
        'rating_stars' => 'decimal:1',
        'rating_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function keywords(): HasMany
    {
        return $this->hasMany(ProductKeyword::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
