<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductKeyword extends Model
{
    protected $fillable = [
        'product_id',
        'keyword',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
