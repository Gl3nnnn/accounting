<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add commonly expected indexes used by legacy queries.
        // These are safe to add if tables already exist.

        if (Schema::hasTable('soa_h')) {
            $this->addIndexIfNotExists('soa_h', ['customer_h_id'], 'soa_h_customer_h_id_idx');
            $this->addIndexIfNotExists('soa_h', ['soa_no'], 'soa_h_soa_no_idx');
            $this->addIndexIfNotExists('soa_h', ['soa_date'], 'soa_h_soa_date_idx');
        }

        if (Schema::hasTable('soa_d')) {
            $this->addIndexIfNotExists('soa_d', ['soa_h_id'], 'soa_d_soa_h_id_idx');
            $this->addIndexIfNotExists('soa_d', ['schedule_h_id'], 'soa_d_schedule_h_id_idx');
        }

        if (Schema::hasTable('ledger')) {
            $this->addIndexIfNotExists('ledger', ['gl_account_id'], 'ledger_gl_account_id_idx');
            $this->addIndexIfNotExists('ledger', ['trans_date'], 'ledger_trans_date_idx');
            // Helps balance computations - only if column exists
            if (Schema::hasColumn('ledger', 'description')) {
                $this->addIndexIfNotExists('ledger', ['description'], 'ledger_description_idx');
            }
        }
    }

    private function addIndexIfNotExists(string $table, array $columns, string $indexName): void
    {
        try {
            $indexes = \Illuminate\Support\Facades\DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            if (count($indexes) === 0) {
                Schema::table($table, function (Blueprint $t) use ($columns, $indexName) {
                    $t->index($columns, $indexName);
                });
            }
        } catch (\Exception $e) {
            // Table might not exist or other issue - skip gracefully
        }
    }

    public function down(): void
    {
        // Laravel requires specifying the exact index names to drop them.
        $tables = ['soa_h', 'soa_d', 'ledger'];
        $indexes = [
            'soa_h' => ['soa_h_customer_h_id_idx', 'soa_h_soa_no_idx', 'soa_h_soa_date_idx'],
            'soa_d' => ['soa_d_soa_h_id_idx', 'soa_d_schedule_h_id_idx'],
            'ledger' => ['ledger_gl_account_id_idx', 'ledger_trans_date_idx', 'ledger_description_idx'],
        ];
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                try {
                    Schema::table($table, function (Blueprint $t) use ($table, $indexes) {
                        foreach ($indexes[$table] as $index) {
                            $t->dropIndex($index);
                        }
                    });
                } catch (\Exception $e) {
                    // Skip if index doesn't exist
                }
            }
        }
    }
};

