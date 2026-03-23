<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->string('order_id', 36);
            $table->string('product_id', 36)->nullable();
            $table->string('product_name');
            $table->string('product_image_url', 500);
            $table->unsignedInteger('product_price_cents');
            $table->decimal('product_rating_stars', 2, 1)->nullable();
            $table->unsignedInteger('product_rating_count')->nullable();
            $table->unsignedTinyInteger('quantity');
            $table->string('delivery_option_id', 10)->nullable();
            $table->dateTime('estimated_delivery_at', 3);
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
            $table->foreign('delivery_option_id')->references('id')->on('delivery_options')->nullOnDelete();
            $table->index(['order_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
