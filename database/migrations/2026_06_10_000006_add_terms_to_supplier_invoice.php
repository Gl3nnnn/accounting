<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('supplier_invoice')) {
            return;
        }

        Schema::table('supplier_invoice', function (Blueprint $table) {
            if (!Schema::hasColumn('supplier_invoice', 'terms')) {
                $table->integer('terms')->default(0);
            }
        });
    }

    public function down(): void
    {
        // SQLite does not support dropping columns reliably; keep as no-op.
        // If you use a different DB in production, implement dropping there.
    }
};

