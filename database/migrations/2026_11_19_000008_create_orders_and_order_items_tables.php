<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Gönderen / Sipariş Veren Bilgileri
            $table->string('customer_name', 120);
            $table->string('customer_phone', 30);
            $table->string('customer_email', 150)->nullable();

            // Alıcı Bilgileri
            $table->string('recipient_name', 120);
            $table->string('recipient_phone', 30);

            // Aksaray Teslimat Adresi
            $table->string('delivery_city', 60)->default('Aksaray');
            $table->string('delivery_district', 100);
            $table->text('delivery_address');
            $table->string('delivery_building_no', 40)->nullable();
            $table->text('delivery_notes')->nullable();

            // Teslimat Zamanı & Bölgesi
            $table->date('delivery_date');
            $table->string('delivery_time_slot', 100);
            $table->foreignId('delivery_region_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('delivery_time_slot_id')->nullable()->constrained()->nullOnDelete();

            // Duygusal Çiçek Kart Notu
            $table->text('card_note')->nullable();
            $table->string('card_sender_name', 100)->nullable();
            $table->boolean('is_anonymous')->default(false);

            // Ödeme & Tutar
            $table->string('payment_method', 40);
            $table->string('payment_status', 40)->default('pending');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('delivery_fee', 10, 2)->default(0.00);
            $table->decimal('slot_fee', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2);

            // Durum & Atölye
            $table->string('status', 40)->default('pending');
            $table->string('proof_photo_path')->nullable();
            $table->text('workshop_notes')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'delivery_date']);
            $table->index(['customer_phone']);
            $table->index(['payment_status']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->nullOnDelete();
            $table->foreignId('variant_id')->nullable()->nullOnDelete();

            $table->string('product_name', 180);
            $table->string('variant_name', 100)->nullable();
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('line_total', 10, 2);
            $table->string('product_image_url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
