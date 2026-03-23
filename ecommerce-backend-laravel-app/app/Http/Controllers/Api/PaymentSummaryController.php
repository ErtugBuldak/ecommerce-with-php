<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentSummaryResource;
use App\Models\Cart;
use App\Services\PricingService;
use Illuminate\Http\Request;

class PaymentSummaryController extends Controller
{
    public function __construct(
        protected PricingService $pricingService
    ) {
    }

    public function show(Request $request)
    {
        /** @var Cart $cart */
        $cart = $request->attributes->get('guestCart');

        return new PaymentSummaryResource($this->pricingService->fromCart($cart));
    }
}
