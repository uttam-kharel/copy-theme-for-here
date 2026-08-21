<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->text('education')->nullable()->after('qualification');
            $table->unsignedSmallInteger('experience_years')->nullable()->after('education');
            $table->text('opd_times')->nullable()->after('experience_years');
            $table->text('achievements')->nullable()->after('opd_times');
            $table->string('languages')->nullable()->after('achievements');
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['education', 'experience_years', 'opd_times', 'achievements', 'languages']);
        });
    }
};
