<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_notifications', function (Blueprint $table) {
            $table->string('content_type')->default('text')->after('image'); // text, image, pdf
            $table->string('content_url')->nullable()->after('content_type');
            $table->integer('sort_order')->default(0)->after('ends_at');
        });
    }

    public function down(): void
    {
        Schema::table('site_notifications', function (Blueprint $table) {
            $table->dropColumn(['content_type', 'content_url', 'sort_order']);
        });
    }
};
