<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('qr_token', 32)->unique();
            $table->string('sender_name', 120)->nullable();
            $table->string('recipient_name', 120);
            $table->string('title', 160)->default('Sana Özel Bir Çiçek ve Mesaj Var 🌸');
            $table->text('message');
            $table->string('media_type', 30)->default('none'); // none, youtube, spotify, audio, photo
            $table->string('media_url', 500)->nullable();
            $table->string('theme', 40)->default('floral_rose'); // floral_rose, classic_gold, romantic_lavender
            $table->string('music_preset', 40)->default('romantic_piano');
            $table->unsignedInteger('view_count')->default(0);
            $table->timestamp('first_viewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_cards');
    }
};
