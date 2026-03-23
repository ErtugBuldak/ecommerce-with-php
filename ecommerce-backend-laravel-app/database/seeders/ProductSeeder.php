<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $json = File::get(database_path('seed-data/products.json'));
        $products = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        $timestamp = now();

        $productRows = array_map(static function (array $product) use ($timestamp): array {
            return [
                'id' => (string) $product['id'],
                'name' => (string) $product['name'],
                'image_url' => (string) $product['image'],
                'price_cents' => (int) $product['priceCents'],
                'rating_stars' => (float) $product['rating']['stars'],
                'rating_count' => (int) $product['rating']['count'],
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }, $products);

        Product::query()->upsert(
            $productRows,
            ['id'],
            ['name', 'image_url', 'price_cents', 'rating_stars', 'rating_count', 'is_active', 'updated_at']
        );

        $productIds = array_map(static fn (array $product): string => (string) $product['id'], $products);

        DB::table('product_keywords')
            ->whereIn('product_id', $productIds)
            ->delete();

        $keywordRows = [];

        foreach ($products as $product) {
            foreach ($product['keywords'] as $keyword) {
                $keywordRows[] = [
                    'product_id' => (string) $product['id'],
                    'keyword' => (string) $keyword,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }
        }

        DB::table('product_keywords')->insert($keywordRows);
    }
}
