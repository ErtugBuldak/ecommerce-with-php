<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $query = Product::query()
            ->with('keywords')
            ->where('is_active', true)
            ->orderBy('created_at');

        if ($search !== '') {
            $normalizedSearch = mb_strtolower($search);

            $query->where(function ($query) use ($normalizedSearch): void {
                $query
                    ->whereRaw('LOWER(name) LIKE ?', ["%{$normalizedSearch}%"])
                    ->orWhereHas('keywords', function ($keywordQuery) use ($normalizedSearch): void {
                        $keywordQuery->whereRaw('LOWER(keyword) LIKE ?', ["%{$normalizedSearch}%"]);
                    });
            });
        }

        return ProductResource::collection($query->get());
    }
}
