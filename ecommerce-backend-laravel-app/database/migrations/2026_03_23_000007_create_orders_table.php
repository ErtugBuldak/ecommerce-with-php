<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->string('id', 36)->primary();
            $table->foreignId('guest_id')->constrained('guests')->cascadeOnDelete();
            $table->dateTime('ordered_at', 3);
            $table->unsignedInteger('product_cost_cents');
            $table->unsignedInteger('shipping_cost_cents');
            $table->unsignedInteger('tax_cents');
            $table->unsignedInteger('total_cost_cents');
            $table->timestamps();

            $table->index(['guest_id', 'ordered_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
