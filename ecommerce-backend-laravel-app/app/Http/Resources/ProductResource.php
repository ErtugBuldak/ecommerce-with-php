<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'image' => (string) $this->image_url,
            'name' => (string) $this->name,
            'rating' => [
                'stars' => (float) $this->rating_stars,
                'count' => (int) $this->rating_count,
            ],
            'priceCents' => (int) $this->price_cents,
            'keywords' => $this->whenLoaded(
                'keywords',
                fn (): array => $this->keywords->pluck('keyword')->values()->all(),
                []
            ),
            'createdAt' => $this->created_at?->toJSON(),
            'updatedAt' => $this->updated_at?->toJSON(),
        ];
    }
}
