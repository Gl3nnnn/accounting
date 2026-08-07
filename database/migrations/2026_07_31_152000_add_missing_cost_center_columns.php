<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('cost_center', 'active')) {
            DB::statement("ALTER TABLE cost_center ADD COLUMN active CHAR(1) NOT NULL DEFAULT 'Y' AFTER name_cost_center");
        }
        if (!DB::getSchemaBuilder()->hasColumn('cost_center', 'login_id')) {
            DB::statement("ALTER TABLE cost_center ADD COLUMN login_id CHAR(36) NULL AFTER active");
        }
        if (!DB::getSchemaBuilder()->hasColumn('cost_center', 'last_update')) {
            DB::statement("ALTER TABLE cost_center ADD COLUMN last_update CHAR(20) NOT NULL DEFAULT '' AFTER login_id");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('cost_center', 'active')) {
            DB::statement("ALTER TABLE cost_center DROP COLUMN active");
        }
        if (DB::getSchemaBuilder()->hasColumn('cost_center', 'login_id')) {
            DB::statement("ALTER TABLE cost_center DROP COLUMN login_id");
        }
        if (DB::getSchemaBuilder()->hasColumn('cost_center', 'last_update')) {
            DB::statement("ALTER TABLE cost_center DROP COLUMN last_update");
        }
    }
};