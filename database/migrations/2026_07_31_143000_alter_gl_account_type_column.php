<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The gl_account table was originally created from a legacy schema
        // where gl_account_type was CHAR(2) (storing codes like AC, AL, LC, X, LL, EC, R, AO).
        // The Laravel migration defined it as string (VARCHAR 255), but the actual
        // database column was never updated. This caused "Data too long for column"
        // errors when users entered values longer than 2 characters.
        //
        // We also widen code_gl_account (CHAR 20 -> VARCHAR 255) and
        // title_gl_account (CHAR 100 -> VARCHAR 255) to match the migration
        // definition and prevent similar truncation errors.
        DB::statement("ALTER TABLE gl_account MODIFY code_gl_account VARCHAR(255) NULL");
        DB::statement("ALTER TABLE gl_account MODIFY title_gl_account VARCHAR(255) NULL");
        DB::statement("ALTER TABLE gl_account MODIFY currency VARCHAR(255) NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE gl_account MODIFY code_gl_account CHAR(20) NOT NULL");
        DB::statement("ALTER TABLE gl_account MODIFY title_gl_account CHAR(100) NOT NULL");
        DB::statement("ALTER TABLE gl_account MODIFY currency CHAR(3) NULL");
    }
};
