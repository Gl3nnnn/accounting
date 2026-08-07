<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQLite in dev: add columns so controller inserts match schema.
        if (! Schema::hasTable('soa_h')) {
            return;
        }

        Schema::table('soa_h', function (Blueprint $table) {
            if (! $this->hasColumn('soa_h', 'total_charges')) {
                $table->decimal('total_charges', 18, 2)->default(0);
            }
            if (! $this->hasColumn('soa_h', 'total_credits')) {
                $table->decimal('total_credits', 18, 2)->default(0);
            }
            if (! $this->hasColumn('soa_h', 'total_amount_due')) {
                $table->decimal('total_amount_due', 18, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('soa_h')) {
            return;
        }

        Schema::table('soa_h', function (Blueprint $table) {
            // SQLite does not support dropping columns reliably.
            // Keep this as no-op for safety.
        });
    }

    private function hasColumn(string $table, string $column): bool
    {
        return Schema::hasColumn($table, $column);
    }
};

