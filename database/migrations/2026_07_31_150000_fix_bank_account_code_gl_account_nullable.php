<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE bank_account MODIFY code_gl_account CHAR(20) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE bank_account MODIFY code_gl_account CHAR(20) NOT NULL");
    }
};