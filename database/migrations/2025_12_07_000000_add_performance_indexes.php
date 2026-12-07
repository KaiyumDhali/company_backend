<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $indexes = [
        'product_features' => ['product_id'],
        'service_features' => ['service_id'],
        'products'         => ['category_id', 'status'],
        'services'         => ['category_id'],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $columns) {
            if (! Schema::hasTable($table)) continue;
            foreach ($columns as $col) {
                if (! Schema::hasColumn($table, $col)) continue;
                try {
                    Schema::table($table, fn (Blueprint $t) => $t->index($col, "{$table}_{$col}_perf_index"));
                } catch (\Throwable $e) {
                    // index already exists - ignore
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $columns) {
            if (! Schema::hasTable($table)) continue;
            foreach ($columns as $col) {
                try {
                    Schema::table($table, fn (Blueprint $t) => $t->dropIndex("{$table}_{$col}_perf_index"));
                } catch (\Throwable $e) {}
            }
        }
    }
};
