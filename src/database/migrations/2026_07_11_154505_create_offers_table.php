<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('sku')->unique();
            $table->unsignedInteger('price')->default(0);

            $table->foreignId('currency_id')
                ->constrained('currencies');

            $table->integer('quantity')->default(0);

            $table->jsonb('options')->nullable();

            $table->timestamps();

            $table->index(['product_id', 'quantity']);

            $table->index('product_id')
                ->where('quantity > 0')
                ->name('idx_offers_in_stock');

            $table->index('options')->using('gin');

            $table->unique(['product_id', 'options']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
