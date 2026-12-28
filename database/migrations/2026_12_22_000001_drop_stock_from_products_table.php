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
            $driver = DB::getDriverName();

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $indexes = collect(DB::select("SHOW INDEX FROM `products` WHERE Column_name = 'stock'"))
                    ->pluck('Key_name')
                    ->unique()
                    ->filter(fn ($name) => $name !== 'PRIMARY');
            } elseif ($driver === 'sqlite') {
                $indexes = collect(DB::select("PRAGMA index_list('products')"))
                    ->filter(function ($idx) {
                        $cols = collect(DB::select("PRAGMA index_info('{$idx->name}')"))->pluck('name');

                        return $cols->contains('stock');
                    })
                    ->pluck('name')
                    ->unique();
            } else {
                $indexes = collect();
            }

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
