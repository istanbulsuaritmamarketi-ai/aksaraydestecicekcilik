<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_notes', function (Blueprint $table) {
            $table->id();
            $table->string('category', 60); // Aşk & Romantizm, Doğum Günü, Özür Dilerim, Tebrik, Anneler Günü, vb.
            $table->string('title', 100);
            $table->text('content');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['category', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_notes');
    }
};
