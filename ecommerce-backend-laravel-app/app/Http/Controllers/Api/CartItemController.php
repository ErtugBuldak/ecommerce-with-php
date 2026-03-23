<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartItemResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\DeliveryOption;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartItemController extends Controller
{
    public function index(Request $request)
    {
        /** @var Cart $cart */
        $cart = $request->attributes->get('guestCart');

        $query = CartItem::query()
            ->where('cart_id', $cart->id)
            ->orderBy('id');

        if ($request->query('expand') === 'product') {
            $query->with('product.keywords');
        }

        return CartItemResource::collection($query->get());
    }

    public function store(StoreCartItemRequest $request)
    {
        /** @var Cart $cart */
        $cart = $request->attributes->get('guestCart');

        $payload = $request->validated();

        if (!DeliveryOption::query()->whereKey('1')->exists()) {
            throw ValidationException::withMessages([
                'deliveryOptionId' => ['Default delivery option "1" is missing.'],
            ]);
        }

        $cartItem = CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('product_id', $payload['productId'])
            ->first();

        if ($cartItem !== null) {
            $newQuantity = (int) $cartItem->quantity + (int) $payload['quantity'];

            if ($newQuantity > 10) {
                throw ValidationException::withMessages([
                    'quantity' => ['Quantity cannot exceed 10 per cart line.'],
                ]);
            }

            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            $cartItem = CartItem::query()->create([
                'cart_id' => $cart->id,
                'product_id' => $payload['productId'],
                'quantity' => $payload['quantity'],
                'delivery_option_id' => '1',
            ]);
        }

        return (new CartItemResource($cartItem->fresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateCartItemRequest $request, string $productId)
    {
        /** @var Cart $cart */
        $cart = $request->attributes->get('guestCart');

        $payload = $request->validated();

        $cartItem = CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->firstOrFail();

        if (array_key_exists('quantity', $payload)) {
            $cartItem->quantity = $payload['quantity'];
        }

        if (array_key_exists('deliveryOptionId', $payload)) {
            $cartItem->delivery_option_id = $payload['deliveryOptionId'];
        }

        $cartItem->save();

        return new CartItemResource($cartItem->fresh());
    }

    public function destroy(Request $request, string $productId)
    {
        /** @var Cart $cart */
        $cart = $request->attributes->get('guestCart');

        $cartItem = CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->firstOrFail();

        $cartItem->delete();

        return response()->noContent();
    }
}
