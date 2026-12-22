<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('products', 'stock')) {
            $indexes = collect(DB::select("SHOW INDEX FROM `products` WHERE Column_name = 'stock'"))
                ->pluck('Key_name')
                ->unique()
                ->filter(fn ($name) => $name !== 'PRIMARY');

            Schema::table('products', function (Blueprint $table) use ($indexes) {
                foreach ($indexes as $indexName) {
                    $table->dropIndex($indexName);
                }
                $table->dropColumn('stock');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('products', 'stock')) {
            Schema::table('products', function (Blueprint $table) {
                $table->integer('stock')->default(0)->after('price')->index('products_stock_index');
            });
        }
    }
};