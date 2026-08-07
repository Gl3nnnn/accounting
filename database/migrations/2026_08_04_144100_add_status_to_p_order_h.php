<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('p_order_h', 'status')) {
            DB::statement("ALTER TABLE p_order_h ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Open' AFTER terms");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('p_order_h', 'status')) {
            DB::statement("ALTER TABLE p_order_h DROP COLUMN status");
        }
    }
};