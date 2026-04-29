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
        Schema::create('inventory_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('field_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tree_species_id')->constrained()->cascadeOnDelete();
            $table->enum('size_class', ['seedling', '3_4', '4_5', '5_6', '6_7', '7_8', '8_9', '9_plus']);
            $table->enum('grade', ['premium', 'standard', 'economy', 'cull'])->default('standard');
            $table->unsignedInteger('count_available')->default(0);
            $table->unsignedInteger('count_reserved')->default(0);
            $table->unsignedInteger('count_sold')->default(0);
            $table->unsignedInteger('count_removed')->default(0);
            $table->decimal('estimated_price', 10, 2)->nullable();
            $table->unsignedSmallInteger('planting_year')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_lots');
    }
};
