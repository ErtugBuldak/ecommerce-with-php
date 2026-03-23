<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => (int) $this->id,
            'productId' => (string) $this->product_id,
            'quantity' => (int) $this->quantity,
            'deliveryOptionId' => (string) $this->delivery_option_id,
            'createdAt' => $this->created_at?->toJSON(),
            'updatedAt' => $this->updated_at?->toJSON(),
        ];

        if ($request->query('expand') === 'product' && $this->relationLoaded('product') && $this->product !== null) {
            $data['product'] = new ProductResource($this->product);
        }

        return $data;
    }
}
