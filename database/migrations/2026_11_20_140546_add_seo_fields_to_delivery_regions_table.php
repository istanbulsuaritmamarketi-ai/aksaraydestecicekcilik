<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_regions', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('seo_title')->nullable()->after('slug');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->text('seo_content')->nullable()->after('seo_description');
            $table->string('landmarks')->nullable()->after('seo_content');
        });
    }

    public function down(): void
    {
        Schema::table('delivery_regions', function (Blueprint $table) {
            $table->dropColumn(['slug', 'seo_title', 'seo_description', 'seo_content', 'landmarks']);
        });
    }
};
