<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE ack_rec MODIFY COLUMN ack_rec_no VARCHAR(50) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE ack_rec MODIFY COLUMN ack_rec_no CHAR(10) NOT NULL");
    }
};