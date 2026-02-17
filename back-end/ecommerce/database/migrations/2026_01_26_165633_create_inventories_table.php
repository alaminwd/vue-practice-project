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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('color_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();
            $table->foreignId('size_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();
            $table->decimal('price', 10, 2);
            $table->enum('discount_type', ['percentage', 'fixed'])
                  ->nullable();
            $table->decimal('discount', 10, 2)
                  ->default(0);
            $table->decimal('final_price', 10, 2);
            $table->integer('quantity')->default(0);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
