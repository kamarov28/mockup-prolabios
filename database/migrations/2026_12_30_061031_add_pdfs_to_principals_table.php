<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('principals', function (Blueprint $table) {
            $table->string('schedule_pdf', 2048)->nullable()->after('profile_images');
            $table->string('catalog_pdf', 2048)->nullable()->after('schedule_pdf');
        });
    }

    public function down(): void
    {
        Schema::table('principals', function (Blueprint $table) {
            $table->dropColumn(['schedule_pdf', 'catalog_pdf']);
        });
    }
};