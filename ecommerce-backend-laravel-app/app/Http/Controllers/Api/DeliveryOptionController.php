<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeliveryOptionResource;
use App\Models\DeliveryOption;

class DeliveryOptionController extends Controller
{
    public function index()
    {
        $deliveryOptions = DeliveryOption::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return DeliveryOptionResource::collection($deliveryOptions);
    }
}
