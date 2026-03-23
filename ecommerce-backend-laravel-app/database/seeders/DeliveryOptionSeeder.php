<?php

namespace Database\Seeders;

use App\Models\DeliveryOption;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DeliveryOptionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $json = File::get(database_path('seed-data/delivery-options.json'));
        $deliveryOptions = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        $timestamp = now();

        $rows = array_map(static function (array $deliveryOption) use ($timestamp): array {
            return [
                'id' => (string) $deliveryOption['id'],
                'name' => match ((string) $deliveryOption['id']) {
                    '1' => 'Standard',
                    '2' => 'Express',
                    '3' => 'Priority',
                    default => null,
                },
                'delivery_days' => (int) $deliveryOption['deliveryDays'],
                'price_cents' => (int) $deliveryOption['priceCents'],
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }, $deliveryOptions);

        DeliveryOption::query()->upsert(
            $rows,
            ['id'],
            ['name', 'delivery_days', 'price_cents', 'is_active', 'updated_at']
        );
    }
}
