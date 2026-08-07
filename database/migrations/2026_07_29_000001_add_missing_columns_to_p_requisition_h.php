<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('p_requisition_h', function (Blueprint $table) {
            $schema = Schema::getConnection()->getSchemaBuilder();

            // Column additions with existence checks
            $columnDefs = [
                ['name' => 'supplier_id', 'type' => 'uuid', 'nullable' => true, 'after' => 'employee_id'],
                ['name' => 'void', 'type' => 'string', 'params' => [1], 'default' => 'N', 'after' => 'remarks'],
                ['name' => 'pickup_type', 'type' => 'string', 'params' => [50], 'nullable' => true, 'after' => 'void'],
                ['name' => 'approved_by_id', 'type' => 'uuid', 'nullable' => true, 'after' => 'pickup_type'],
                ['name' => 'noted_by_id', 'type' => 'uuid', 'nullable' => true, 'after' => 'approved_by_id'],
                ['name' => 'processed_by_id', 'type' => 'uuid', 'nullable' => true, 'after' => 'noted_by_id'],
                ['name' => 'recommended_by_id', 'type' => 'uuid', 'nullable' => true, 'after' => 'processed_by_id'],
                ['name' => 'date_needed', 'type' => 'date', 'nullable' => true, 'after' => 'recommended_by_id'],
                ['name' => 'pr_amt', 'type' => 'decimal', 'params' => [15, 2], 'default' => '0', 'after' => 'date_needed'],
                ['name' => 'in_vat', 'type' => 'decimal', 'params' => [15, 2], 'default' => '0', 'after' => 'pr_amt'],
                ['name' => 'budget_exp', 'type' => 'decimal', 'params' => [15, 2], 'default' => '0', 'after' => 'in_vat'],
                ['name' => 'reason', 'type' => 'text', 'nullable' => true, 'after' => 'budget_exp'],
                ['name' => 'br_no', 'type' => 'string', 'params' => [20], 'nullable' => true, 'after' => 'reason'],
                ['name' => 'supplier_remarks', 'type' => 'text', 'nullable' => true, 'after' => 'br_no'],
            ];

            foreach ($columnDefs as $def) {
                if (!Schema::hasColumn('p_requisition_h', $def['name'])) {
                    $column = $table->{$def['type']}($def['name'], ...($def['params'] ?? []));
                    if ($def['nullable'] ?? false) {
                        $column->nullable();
                    }
                    if (isset($def['default'])) {
                        $column->default($def['default']);
                    }
                    if (isset($def['after'])) {
                        $column->after($def['after']);
                    }
                }
            }

            // Foreign keys (only if they don't exist)
            $foreignKeys = ['supplier_id' => 'supplier', 'approved_by_id' => 'login', 'noted_by_id' => 'login', 'processed_by_id' => 'login', 'recommended_by_id' => 'login'];
            foreach ($foreignKeys as $col => $refTable) {
                try {
                    $table->foreign($col)->references('id')->on($refTable)->onDelete('set null');
                } catch (\Exception $e) {
                    // Foreign key may already exist
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('p_requisition_h', function (Blueprint $table) {
            $columns = [
                'supplier_id', 'void', 'pickup_type', 'approved_by_id', 'noted_by_id',
                'processed_by_id', 'recommended_by_id', 'date_needed', 'pr_amt', 'in_vat',
                'budget_exp', 'reason', 'br_no', 'supplier_remarks',
            ];

            foreach (['supplier_id', 'approved_by_id', 'noted_by_id', 'processed_by_id', 'recommended_by_id'] as $fk) {
                try {
                    $table->dropForeign([$fk]);
                } catch (\Exception $e) {
                    // Foreign key may not exist
                }
            }

            foreach ($columns as $col) {
                if (Schema::hasColumn('p_requisition_h', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

