<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class PricingService
{
    public function fromCart(Cart $cart): array
    {
        $cartItems = $cart->items()->with(['product', 'deliveryOption'])->get();

        return $this->fromCartItems($cartItems);
    }

    public function fromCartItems(Collection $cartItems): array
    {
        $cartItems->loadMissing(['product', 'deliveryOption']);

        $totalItems = 0;
        $productCostCents = 0;
        $shippingCostCents = 0;

        foreach ($cartItems as $cartItem) {
            $product = $cartItem->product;
            $deliveryOption = $cartItem->deliveryOption;

            if ($product === null || $deliveryOption === null) {
                throw ValidationException::withMessages([
                    'cart' => ['Cart contains an invalid product or delivery option.'],
                ]);
            }

            $totalItems += (int) $cartItem->quantity;
            $productCostCents += (int) $product->price_cents * (int) $cartItem->quantity;
            $shippingCostCents += (int) $deliveryOption->price_cents;
        }

        $totalCostBeforeTaxCents = $productCostCents + $shippingCostCents;
        $taxCents = (int) round($totalCostBeforeTaxCents * 0.10);
        $totalCostCents = $totalCostBeforeTaxCents + $taxCents;

        return [
            'totalItems' => $totalItems,
            'productCostCents' => $productCostCents,
            'shippingCostCents' => $shippingCostCents,
            'totalCostBeforeTaxCents' => $totalCostBeforeTaxCents,
            'taxCents' => $taxCents,
            'totalCostCents' => $totalCostCents,
        ];
    }
}
