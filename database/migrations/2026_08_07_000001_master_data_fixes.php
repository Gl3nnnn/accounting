<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Master Data, Configuration & Administration review - schema alignment.
 *
 * Aligns the live (legacy) MySQL schema with what the Laravel modules and
 * their validations/views expect. Every statement is guarded so the migration
 * is safe to run repeatedly and on fresh installs.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->permissiveMode(function () {
            $this->fixCustomer();
            $this->fixBooks();
            $this->fixItems();
            $this->fixFixedAssets();
            $this->fixFixedAssetLocations();
            $this->fixPositions();
            $this->fixDepartments();
            $this->fixItemCategories();
            $this->fixLoginPasswords();
            $this->dropDuplicateTaxTypeIndexes();
        });
    }

    private function permissiveMode(callable $callback): void
    {
        $connection = DB::connection();
        $previous = $connection->selectOne('SELECT @@SESSION.sql_mode AS mode')->mode;

        try {
            $connection->statement("SET SESSION sql_mode = ''");
            $callback();
        } finally {
            $connection->statement("SET SESSION sql_mode = ?", [$previous]);
        }
    }

    private function fixCustomer(): void
    {
        if (!Schema::hasTable('customer_h')) {
            return;
        }

        if (Schema::hasColumn('customer_h', 'tin_no')) {
            DB::statement('ALTER TABLE customer_h MODIFY tin_no CHAR(20) NULL');
        }
    }

    private function fixBooks(): void
    {
        if (!Schema::hasTable('book')) {
            return;
        }

        $widening = [
            'isbn_no' => 100,
            'title' => 150,
            'author' => 150,
            'publisher' => 150,
            'ref_no' => 100,
        ];

        foreach ($widening as $column => $length) {
            if (Schema::hasColumn('book', $column)) {
                DB::statement("ALTER TABLE book MODIFY `{$column}` VARCHAR({$length}) NULL");
            }
        }
    }

    private function fixItems(): void
    {
        if (!Schema::hasTable('item')) {
            return;
        }

        if (Schema::hasColumn('item', 'brand')) {
            DB::statement('ALTER TABLE item MODIFY brand VARCHAR(100) NULL');
        }
    }

    private function fixFixedAssets(): void
    {
        if (!Schema::hasTable('fixed_asset')) {
            return;
        }

        $additions = [
            'fixed_asset_location_id' => "ALTER TABLE fixed_asset ADD COLUMN fixed_asset_location_id CHAR(36) NULL AFTER asset_category_id",
            'date_acquired' => "ALTER TABLE fixed_asset ADD COLUMN date_acquired DATE NULL AFTER fixed_asset_location_id",
            'acquisition_cost' => "ALTER TABLE fixed_asset ADD COLUMN acquisition_cost DECIMAL(15,2) NULL AFTER date_acquired",
            'useful_life' => "ALTER TABLE fixed_asset ADD COLUMN useful_life INT NULL AFTER acquisition_cost",
            'depreciation_method' => "ALTER TABLE fixed_asset ADD COLUMN depreciation_method VARCHAR(50) NULL AFTER useful_life",
            'depreciation_rate' => "ALTER TABLE fixed_asset ADD COLUMN depreciation_rate DECIMAL(5,2) NULL AFTER depreciation_method",
            'accumulated_depreciation' => "ALTER TABLE fixed_asset ADD COLUMN accumulated_depreciation DECIMAL(15,2) NULL AFTER depreciation_rate",
            'book_value' => "ALTER TABLE fixed_asset ADD COLUMN book_value DECIMAL(15,2) NULL AFTER accumulated_depreciation",
            'salvage_value' => "ALTER TABLE fixed_asset ADD COLUMN salvage_value DECIMAL(15,2) NULL AFTER book_value",
            'debit_gl_account_id' => "ALTER TABLE fixed_asset ADD COLUMN debit_gl_account_id CHAR(36) NULL AFTER salvage_value",
            'credit_gl_account_id' => "ALTER TABLE fixed_asset ADD COLUMN credit_gl_account_id CHAR(36) NULL AFTER debit_gl_account_id",
            'depreciation_gl_account_id' => "ALTER TABLE fixed_asset ADD COLUMN depreciation_gl_account_id CHAR(36) NULL AFTER credit_gl_account_id",
            'status' => "ALTER TABLE fixed_asset ADD COLUMN status VARCHAR(20) NULL AFTER depreciation_gl_account_id",
            'remarks' => "ALTER TABLE fixed_asset ADD COLUMN remarks TEXT NULL AFTER status",
        ];

        foreach ($additions as $column => $sql) {
            if (!Schema::hasColumn('fixed_asset', $column)) {
                DB::statement($sql);
            }
        }

        if (Schema::hasColumn('fixed_asset', 'desc_fixed_asset')) {
            DB::statement('ALTER TABLE fixed_asset MODIFY desc_fixed_asset VARCHAR(255) NULL');
        }
    }

    private function fixFixedAssetLocations(): void
    {
        if (!Schema::hasTable('fixed_asset_location')) {
            return;
        }

        if (Schema::hasColumn('fixed_asset_location', 'fixed_asset_id')) {
            DB::statement('ALTER TABLE fixed_asset_location MODIFY fixed_asset_id CHAR(36) NULL');
        }

        if (Schema::hasColumn('fixed_asset_location', 'location')) {
            DB::statement('ALTER TABLE fixed_asset_location MODIFY location VARCHAR(100) NULL');
        }

        $additions = [
            'name_fixed_asset_location' => "ALTER TABLE fixed_asset_location ADD COLUMN name_fixed_asset_location VARCHAR(100) NULL",
            'desc_fixed_asset_location' => "ALTER TABLE fixed_asset_location ADD COLUMN desc_fixed_asset_location TEXT NULL",
            'login_id' => "ALTER TABLE fixed_asset_location ADD COLUMN login_id CHAR(36) NULL",
            'last_update' => "ALTER TABLE fixed_asset_location ADD COLUMN last_update VARCHAR(20) NULL",
            'created_at' => "ALTER TABLE fixed_asset_location ADD COLUMN created_at TIMESTAMP NULL",
            'updated_at' => "ALTER TABLE fixed_asset_location ADD COLUMN updated_at TIMESTAMP NULL",
        ];

        foreach ($additions as $column => $sql) {
            if (!Schema::hasColumn('fixed_asset_location', $column)) {
                DB::statement($sql);
            }
        }

        if (Schema::hasColumn('fixed_asset_location', 'location') && Schema::hasColumn('fixed_asset_location', 'name_fixed_asset_location')) {
            DB::statement(
                "UPDATE fixed_asset_location
                 SET name_fixed_asset_location = location
                 WHERE (name_fixed_asset_location IS NULL OR name_fixed_asset_location = '')
                   AND location IS NOT NULL"
            );
        }
    }

    private function fixPositions(): void
    {
        if (!Schema::hasTable('position')) {
            return;
        }

        if (!Schema::hasColumn('position', 'rate')) {
            DB::statement('ALTER TABLE position ADD COLUMN rate DECIMAL(10,2) NULL');
        }

        if (!Schema::hasColumn('position', 'desc_position')) {
            DB::statement('ALTER TABLE position ADD COLUMN desc_position VARCHAR(255) NULL');
        }

        if (Schema::hasColumn('position', 'code_position')) {
            DB::statement('ALTER TABLE position MODIFY code_position VARCHAR(20) NOT NULL');
        }

        if (Schema::hasColumn('position', 'name_position')) {
            DB::statement('ALTER TABLE position MODIFY name_position VARCHAR(100) NOT NULL');
        }
    }

    private function fixDepartments(): void
    {
        if (!Schema::hasTable('department')) {
            return;
        }

        if (!Schema::hasColumn('department', 'login_id')) {
            DB::statement('ALTER TABLE department ADD COLUMN login_id CHAR(36) NULL');
        }

        if (!Schema::hasColumn('department', 'last_update')) {
            DB::statement('ALTER TABLE department ADD COLUMN last_update VARCHAR(20) NULL');
        }

        if (Schema::hasColumn('department', 'code_department')) {
            DB::statement('ALTER TABLE department MODIFY code_department VARCHAR(20) NOT NULL');
        }

        if (Schema::hasColumn('department', 'name_department')) {
            DB::statement('ALTER TABLE department MODIFY name_department VARCHAR(100) NULL');
        }
    }

    private function fixItemCategories(): void
    {
        if (!Schema::hasTable('item_category')) {
            return;
        }

        if (!Schema::hasColumn('item_category', 'desc_item_category')) {
            DB::statement('ALTER TABLE item_category ADD COLUMN desc_item_category TEXT NULL');
        }

        if (!Schema::hasColumn('item_category', 'login_id')) {
            DB::statement('ALTER TABLE item_category ADD COLUMN login_id CHAR(36) NULL');
        }

        if (!Schema::hasColumn('item_category', 'last_update')) {
            DB::statement('ALTER TABLE item_category ADD COLUMN last_update VARCHAR(20) NULL');
        }
    }

    private function fixLoginPasswords(): void
    {
        if (Schema::hasTable('login') && Schema::hasColumn('login', 'login_pass')) {
            DB::statement('ALTER TABLE login MODIFY login_pass VARCHAR(255) NULL');
        }
    }

    private function dropDuplicateTaxTypeIndexes(): void
    {
        foreach (['customer_tax_type', 'supplier_tax_type'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $indexes = DB::select("SHOW INDEX FROM `{$table}`");

            foreach ($indexes as $index) {
                $name = $index->Key_name;

                if ($name === 'PRIMARY') {
                    continue;
                }

                // Legacy auto-generated duplicates look like "code_..._2", "_3", ...
                if (preg_match('/_[0-9]+$/', $name)) {
                    DB::statement("DROP INDEX `{$name}` ON `{$table}`");
                }
            }
        }
    }
};
