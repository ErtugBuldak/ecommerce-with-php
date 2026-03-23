<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'totalItems' => (int) data_get($this->resource, 'totalItems', 0),
            'productCostCents' => (int) data_get($this->resource, 'productCostCents', 0),
            'shippingCostCents' => (int) data_get($this->resource, 'shippingCostCents', 0),
            'totalCostBeforeTaxCents' => (int) data_get($this->resource, 'totalCostBeforeTaxCents', 0),
            'taxCents' => (int) data_get($this->resource, 'taxCents', 0),
            'totalCostCents' => (int) data_get($this->resource, 'totalCostCents', 0),
        ];
    }
}
