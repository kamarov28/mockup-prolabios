<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('principals', function (Blueprint $table) {
            if (! Schema::hasColumn('principals', 'profile_images')) {
                $table->json('profile_images')->nullable()->after('profile_image_3');
            }
        });

        // Migrasi data lama profile_image_1..3 ke array JSON profile_images
        $rows = DB::table('principals')->get(['id', 'profile_image_1', 'profile_image_2', 'profile_image_3', 'profile_images']);
        foreach ($rows as $row) {
            if (empty($row->profile_images)) {
                $imgs = array_values(array_filter([
                    $row->profile_image_1,
                    $row->profile_image_2,
                    $row->profile_image_3,
                ]));
                if (! empty($imgs)) {
                    DB::table('principals')->where('id', $row->id)->update([
                        'profile_images' => json_encode($imgs),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('principals', function (Blueprint $table) {
            if (Schema::hasColumn('principals', 'profile_images')) {
                $table->dropColumn('profile_images');
            }
        });
    }
};
