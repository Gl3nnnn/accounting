<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Fix: bank_account table uses $table->id() (BIGINT auto-increment)
     * but the BankAccount model uses HasUuid trait which generates UUID strings.
     * Change the id column to CHAR(36) to accept UUIDs.
     */
    public function up(): void
    {
        // Drop the existing auto-increment primary key, then change to UUID
        DB::statement('ALTER TABLE bank_account MODIFY id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE bank_account DROP PRIMARY KEY');
        DB::statement('ALTER TABLE bank_account MODIFY id CHAR(36) NOT NULL');
        DB::statement('ALTER TABLE bank_account ADD PRIMARY KEY (id)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to BIGINT auto-increment
        DB::statement('ALTER TABLE bank_account MODIFY id CHAR(36) NOT NULL');
        DB::statement('ALTER TABLE bank_account DROP PRIMARY KEY');
        DB::statement('ALTER TABLE bank_account MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE bank_account ADD PRIMARY KEY (id)');
    }
};

