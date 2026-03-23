<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_image_url',
        'product_price_cents',
        'product_rating_stars',
        'product_rating_count',
        'quantity',
        'delivery_option_id',
        'estimated_delivery_at',
    ];

    protected $casts = [
        'product_price_cents' => 'integer',
        'product_rating_stars' => 'decimal:1',
        'product_rating_count' => 'integer',
        'quantity' => 'integer',
        'estimated_delivery_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function deliveryOption(): BelongsTo
    {
        return $this->belongsTo(DeliveryOption::class);
    }
}
