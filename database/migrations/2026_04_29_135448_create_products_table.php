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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['tree', 'wreath', 'garland', 'stand', 'ornament', 'food', 'delivery', 'parking', 'hayride', 'other']);
            $table->decimal('unit_price', 10, 2);
            $table->integer('quantity_on_hand')->default(0);
            $table->integer('quantity_sold')->default(0);
            $table->integer('low_stock_threshold')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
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
