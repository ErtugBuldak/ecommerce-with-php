<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'guest_id',
        'ordered_at',
        'product_cost_cents',
        'shipping_cost_cents',
        'tax_cents',
        'total_cost_cents',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'product_cost_cents' => 'integer',
        'shipping_cost_cents' => 'integer',
        'tax_cents' => 'integer',
        'total_cost_cents' => 'integer',
    ];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
