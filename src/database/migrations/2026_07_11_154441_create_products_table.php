<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Query\Expression;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->jsonb('attributes')->nullable();

            $table->unsignedInteger('sort_order')
                ->nullable();

            $table->boolean('is_active')->default(false);

            $table->tsVector('search_vector')
                ->generated(new Expression(
                    "setweight(to_tsvector('russian', coalesce(name, '')), 'A') || " .
                    "setweight(to_tsvector('russian', coalesce(description, '')), 'B')"
                ))
                ->stored();

            $table->timestamps();

            $table->index('search_vector', 'idx_products_search')
                ->using('gin');

            $table->index('attributes', 'idx_products_attributes')
                ->using('gin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
