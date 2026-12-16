<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('principals', function (Blueprint $table) {
            $table->string('logo', 2048)->nullable()->change();
            $table->string('profile_image_1', 2048)->nullable()->change();
            $table->string('profile_image_2', 2048)->nullable()->change();
            $table->string('profile_image_3', 2048)->nullable()->change();
        });
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('principals', function (Blueprint $table) {
            $table->string('logo', 1024)->nullable()->change();
            $table->string('profile_image_1', 255)->nullable()->change();
            $table->string('profile_image_2', 255)->nullable()->change();
            $table->string('profile_image_3', 255)->nullable()->change();
        });
    }
};
