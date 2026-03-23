<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryOptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => (string) $this->id,
            'deliveryDays' => (int) $this->delivery_days,
            'priceCents' => (int) $this->price_cents,
            'createdAt' => $this->created_at?->toJSON(),
            'updatedAt' => $this->updated_at?->toJSON(),
        ];

        if ($request->query('expand') === 'estimatedDeliveryTime') {
            $data['estimatedDeliveryTimeMs'] = now()->addDays((int) $this->delivery_days)->valueOf();
        }

        return $data;
    }
}
