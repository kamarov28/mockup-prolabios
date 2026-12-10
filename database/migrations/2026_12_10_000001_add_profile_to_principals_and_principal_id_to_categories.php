<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('principals', function (Blueprint $table) {
            if (! Schema::hasColumn('principals', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
            }
            if (! Schema::hasColumn('principals', 'description')) {
                $table->text('description')->nullable()->after('address');
            }
            if (! Schema::hasColumn('principals', 'profile_image_1')) {
                $table->string('profile_image_1')->nullable()->after('logo');
            }
            if (! Schema::hasColumn('principals', 'profile_image_2')) {
                $table->string('profile_image_2')->nullable()->after('profile_image_1');
            }
            if (! Schema::hasColumn('principals', 'profile_image_3')) {
                $table->string('profile_image_3')->nullable()->after('profile_image_2');
            }
        });

        // Isi slug untuk prinsipal yang sudah ada
        $principals = DB::table('principals')->get(['id', 'name', 'slug']);
        foreach ($principals as $p) {
            if (empty($p->slug)) {
                $baseSlug = Str::slug($p->name) ?: 'principal-' . $p->id;
                $slug = $baseSlug;
                $counter = 2;
                while (DB::table('principals')->where('slug', $slug)->where('id', '!=', $p->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                DB::table('principals')->where('id', $p->id)->update(['slug' => $slug]);
            }
        }

        Schema::table('product_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('product_categories', 'principal_id')) {
                $table->foreignId('principal_id')->nullable()->after('id')->constrained('principals')->nullOnDelete();
                $table->index(['principal_id', 'parent_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            if (Schema::hasColumn('product_categories', 'principal_id')) {
                $table->dropConstrainedForeignId('principal_id');
            }
        });

        Schema::table('principals', function (Blueprint $table) {
            $cols = array_filter(['slug', 'description', 'profile_image_1', 'profile_image_2', 'profile_image_3'], fn ($c) => Schema::hasColumn('principals', $c));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};