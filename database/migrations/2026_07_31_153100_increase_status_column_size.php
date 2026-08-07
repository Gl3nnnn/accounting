<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Draft'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE soa_h MODIFY COLUMN status CHAR(1) NOT NULL DEFAULT 'D'");
    }
};