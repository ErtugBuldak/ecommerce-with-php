<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Guest;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ResolveGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        $cookieName = (string) config('guest_cart.cookie_name', 'guest_token');
        $token = $request->cookie($cookieName);
        $shouldQueueCookie = false;

        $guest = null;

        if (is_string($token) && $token !== '') {
            $guest = Guest::query()->where('token', $token)->first();
        }

        if ($guest === null) {
            $guest = Guest::query()->create([
                'token' => (string) Str::uuid(),
                'last_seen_at' => now(),
            ]);

            $shouldQueueCookie = true;
        } else {
            $guest->forceFill([
                'last_seen_at' => now(),
            ])->save();
        }

        $cart = $guest->cart;

        if ($cart === null) {
            $cart = $guest->cart()->create();
        }

        $request->attributes->set('guestModel', $guest);
        $request->attributes->set('guestCart', $cart);

        $response = $next($request);

        if ($shouldQueueCookie) {
            $response->headers->setCookie($this->makeGuestCookie($guest->token));
        }

        return $response;
    }

    protected function makeGuestCookie(string $token): \Symfony\Component\HttpFoundation\Cookie
    {
        return Cookie::make(
            (string) config('guest_cart.cookie_name', 'guest_token'),
            $token,
            (int) config('guest_cart.cookie_minutes', 60 * 24 * 180),
            '/',
            config('guest_cart.cookie_domain'),
            (bool) config('guest_cart.cookie_secure', false),
            true,
            false,
            (string) config('guest_cart.cookie_same_site', 'lax')
        );
    }
}
