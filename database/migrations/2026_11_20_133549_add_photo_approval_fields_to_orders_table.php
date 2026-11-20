<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('approval_token', 64)->nullable()->after('proof_photo_path');
            $table->text('customer_revision_note')->nullable()->after('approval_token');
            $table->timestamp('photo_approved_at')->nullable()->after('customer_revision_note');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['approval_token', 'customer_revision_note', 'photo_approved_at']);
        });
    }
};
