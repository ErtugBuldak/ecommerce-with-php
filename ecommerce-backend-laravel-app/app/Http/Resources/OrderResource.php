<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $includeItems = $request->query('expand') === 'products' || $request->isMethod('post');

        $data = [
            'id' => (string) $this->id,
            'orderTimeMs' => $this->ordered_at?->valueOf(),
            'totalCostCents' => (int) $this->total_cost_cents,
            'createdAt' => $this->created_at?->toJSON(),
            'updatedAt' => $this->updated_at?->toJSON(),
        ];

        if ($includeItems && $this->relationLoaded('items')) {
            $data['products'] = OrderItemResource::collection($this->items)->resolve($request);
        }

        return $data;
    }
}
