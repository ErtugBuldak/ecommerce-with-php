<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'productId' => $this->product_id !== null ? (string) $this->product_id : null,
            'quantity' => (int) $this->quantity,
            'estimatedDeliveryTimeMs' => $this->estimated_delivery_at?->valueOf(),
        ];

        if ($request->query('expand') === 'products') {
            $data['product'] = [
                'id' => $this->product_id !== null ? (string) $this->product_id : '',
                'image' => (string) $this->product_image_url,
                'name' => (string) $this->product_name,
                'rating' => [
                    'stars' => (float) ($this->product_rating_stars ?? 0),
                    'count' => (int) ($this->product_rating_count ?? 0),
                ],
                'priceCents' => (int) $this->product_price_cents,
                'keywords' => [],
            ];
        }

        return $data;
    }
}
