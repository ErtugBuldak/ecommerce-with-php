<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Guest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {
    }

    public function index(Request $request)
    {
        /** @var Guest $guest */
        $guest = $request->attributes->get('guestModel');

        $query = Order::query()
            ->where('guest_id', $guest->id)
            ->orderByDesc('ordered_at');

        if ($request->query('expand') === 'products') {
            $query->with('items');
        }

        return OrderResource::collection($query->get());
    }

    public function store(Request $request)
    {
        /** @var Guest $guest */
        $guest = $request->attributes->get('guestModel');

        /** @var Cart $cart */
        $cart = $request->attributes->get('guestCart');

        $order = $this->orderService->placeOrder($guest, $cart);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, string $orderId)
    {
        /** @var Guest $guest */
        $guest = $request->attributes->get('guestModel');

        $query = Order::query()
            ->where('guest_id', $guest->id)
            ->where('id', $orderId);

        if ($request->query('expand') === 'products') {
            $query->with('items');
        }

        $order = $query->firstOrFail();

        return new OrderResource($order);
    }
}
