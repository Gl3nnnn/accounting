<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN soa_no VARCHAR(50) NOT NULL");
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN dup_soa_no VARCHAR(50) NULL");
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN soa_replaced VARCHAR(50) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN soa_no CHAR(10) NOT NULL");
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN dup_soa_no CHAR(10) NULL");
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN soa_replaced CHAR(10) NULL");
    }
};