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
        Schema::create('custom_bouquet_items', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->index(); // flower, greenery, wrapping, ribbon
            $table->string('key', 60)->unique();
            $table->string('name', 150);
            $table->decimal('price', 10, 2)->default(0.00); // flower: dal fiyatı; diğerleri: ek malzeme ücreti
            $table->text('description')->nullable();
            $table->string('color_code', 30)->nullable(); // Hex renk kodu (ambalaj/kurdele için)
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_bouquet_items');
    }
};
