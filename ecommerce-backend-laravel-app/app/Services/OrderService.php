<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Guest;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected PricingService $pricingService
    ) {
    }

    public function placeOrder(Guest $guest, Cart $cart): Order
    {
        return DB::transaction(function () use ($guest, $cart): Order {
            $cartItems = CartItem::query()
                ->where('cart_id', $cart->id)
                ->with(['product', 'deliveryOption'])
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => ['Cart is empty.'],
                ]);
            }

            $summary = $this->pricingService->fromCartItems($cartItems);
            $orderedAt = now();

            $order = Order::query()->create([
                'id' => (string) Str::uuid(),
                'guest_id' => $guest->id,
                'ordered_at' => $orderedAt,
                'product_cost_cents' => $summary['productCostCents'],
                'shipping_cost_cents' => $summary['shippingCostCents'],
                'tax_cents' => $summary['taxCents'],
                'total_cost_cents' => $summary['totalCostCents'],
            ]);

            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                $deliveryOption = $cartItem->deliveryOption;

                if ($product === null || $deliveryOption === null) {
                    throw ValidationException::withMessages([
                        'cart' => ['Cart contains an invalid product or delivery option.'],
                    ]);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_image_url' => $product->image_url,
                    'product_price_cents' => $product->price_cents,
                    'product_rating_stars' => $product->rating_stars,
                    'product_rating_count' => $product->rating_count,
                    'quantity' => $cartItem->quantity,
                    'delivery_option_id' => $deliveryOption->id,
                    'estimated_delivery_at' => $orderedAt->copy()->addDays((int) $deliveryOption->delivery_days),
                ]);
            }

            CartItem::query()
                ->where('cart_id', $cart->id)
                ->delete();

            return $order->load('items');
        });
    }
}
