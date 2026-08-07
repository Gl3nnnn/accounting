<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('course_item')) {
            Schema::create('course_item', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('code_course_item', 20);
                $table->char('desc_course_item', 100)->nullable();
                $table->decimal('min_rating', 10, 2)->nullable();
                $table->decimal('max_rating', 10, 2)->nullable();
                $table->decimal('passing', 10, 2)->nullable();
                $table->text('remarks')->nullable();
                $table->char('updated_by', 36)->nullable();
                $table->char('last_update', 20)->default('');
                $table->decimal('weight', 10, 2)->nullable();
                $table->char('required', 1)->default('N');
            });
        }

        if (!Schema::hasTable('course_item_d')) {
            Schema::create('course_item_d', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->text('sub_item_desc')->nullable();
                $table->char('course_item_id', 36)->nullable();
                $table->integer('points')->default(0);
            });
        }

        if (!Schema::hasTable('course_d')) {
            Schema::create('course_d', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('course_item_id', 36);
                $table->char('course_h_id', 36);
                $table->decimal('min_rating', 10, 2)->nullable();
                $table->decimal('max_rating', 10, 2)->nullable();
                $table->decimal('passing', 10, 2)->nullable();
                $table->char('required', 1)->default('N');
                $table->decimal('weight', 10, 2)->nullable();
                $table->integer('day_no')->nullable();
            });
        }

        if (!Schema::hasTable('course_d_d')) {
            Schema::create('course_d_d', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('course_d_id', 36);
                $table->text('desc_course_d_d')->nullable();
                $table->char('code_course_d_d', 20)->nullable();
                $table->decimal('max_rating', 10, 2)->nullable();
                $table->decimal('passing', 10, 2)->nullable();
            });
        }

        if (!Schema::hasTable('course_h_assess')) {
            Schema::create('course_h_assess', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->text('item_desc')->nullable();
                $table->text('main_group')->nullable();
                $table->text('sub_group')->nullable();
                $table->integer('order_no')->default(1);
                $table->char('course_h_id', 36)->nullable();
            });
        }

        if (!Schema::hasTable('course_h_file_access')) {
            Schema::create('course_h_file_access', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('course_h_file_id', 36);
                $table->date('date_access')->nullable();
                $table->char('instructor_h_id', 36);
                $table->char('granted_by_id', 36);
                $table->text('remarks')->nullable();
            });
        }

        if (!Schema::hasTable('course_h_photo')) {
            Schema::create('course_h_photo', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('course_h_id', 36);
                $table->text('file_name');
                $table->integer('priority')->nullable();
                $table->char('main', 1)->default('N');
            });
        }

        if (!Schema::hasTable('customer_h_attention')) {
            Schema::create('customer_h_attention', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->text('name_attention');
                $table->char('default_attention', 1)->default('N');
                $table->char('customer_h_id', 36);
                $table->char('active', 1)->default('Y');
            });
        }

        if (!Schema::hasTable('customer_h_bill_to')) {
            Schema::create('customer_h_bill_to', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->text('name_bill_to');
                $table->char('default_bill_to', 1)->default('N');
                $table->char('customer_h_id', 36);
                $table->char('active', 1)->default('Y');
            });
        }

        if (!Schema::hasTable('customer_h_flag_reg')) {
            Schema::create('customer_h_flag_reg', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('customer_h_id', 36);
                $table->char('flag_reg_id', 36);
            });
        }

        if (!Schema::hasTable('customer_h_group')) {
            Schema::create('customer_h_group', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('name_group', 100);
                $table->char('customer_h_id', 36)->default('');
                $table->char('login_id', 36)->default('');
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('customer_h_ledger')) {
            Schema::create('customer_h_ledger', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('soa_h_id', 36)->nullable();
                $table->char('soa_no', 10)->nullable();
                $table->date('soa_date')->nullable();
                $table->char('attention', 50)->nullable();
                $table->char('acct_no', 20)->nullable();
                $table->char('dup_soa_no', 10)->nullable();
                $table->date('period_from')->nullable();
                $table->date('period_to')->nullable();
                $table->char('customer_h_id', 36)->nullable();
                $table->char('company', 100)->nullable();
                $table->char('tin_no', 20)->nullable();
                $table->decimal('total_billed', 10, 2)->nullable();
                $table->date('date_received')->nullable();
                $table->char('received_by', 50)->nullable();
                $table->char('currency', 3)->nullable();
                $table->char('void', 1)->nullable();
                $table->text('soa_h_remarks')->nullable();
                $table->char('dr_no', 10)->nullable();
                $table->decimal('usd_rate', 10, 2)->nullable();
                $table->date('res_date')->nullable();
                $table->char('customer_h_attention_id', 36)->nullable();
                $table->char('name_customer_h_attention', 100)->nullable();
                $table->char('customer_h_bill_to_id', 36)->nullable();
                $table->char('name_customer_h_bill_to', 100)->nullable();
                $table->char('customer_d_id', 36)->nullable();
                $table->char('name_endorser', 100)->nullable();
                $table->char('soa_d_id', 36)->nullable();
                $table->char('schedule_h_id', 36)->nullable();
                $table->char('schedule_h_from_to', 100)->nullable();
                $table->char('student_id', 36)->nullable();
                $table->char('name_student', 50)->nullable();
                $table->char('code_rank', 50)->nullable();
                $table->char('code_course_h', 50)->nullable();
                $table->decimal('soa_d_course_fee_d', 10, 2)->nullable();
                $table->decimal('soa_d_amount_due_d', 10, 2)->nullable();
                $table->decimal('soa_d_amount_discount_d', 10, 2)->nullable();
                $table->decimal('soa_d_arr_discount_d', 10, 2)->nullable();
                $table->decimal('soa_d_amount_paid_d', 10, 2)->nullable();
                $table->char('soa_d_remarks_d', 100)->nullable();
                $table->decimal('soa_d_food', 10, 2)->nullable();
                $table->decimal('soa_d_hotel', 10, 2)->nullable();
                $table->decimal('soa_d_transpo', 10, 2)->nullable();
                $table->char('fleet', 100)->nullable();
                $table->decimal('soa_d_course_fee_dollar', 10, 2)->nullable();
                $table->char('registration_d_id', 36)->nullable();
                $table->char('customer_h_vessel_id', 36)->nullable();
                $table->char('vessel_name', 100)->nullable();
                $table->decimal('soa_d_bank_charges', 10, 2)->nullable();
                $table->char('soa_d_particulars', 100)->nullable();
                $table->char('soa_d_deb_gl_account_id', 36)->nullable();
                $table->decimal('soa_d_deb_amount', 10, 2)->nullable();
                $table->char('soa_d_cred_gl_account_id', 36)->nullable();
                $table->decimal('soa_d_cred_amount', 10, 2)->nullable();
                $table->date('soa_d_date_sp')->nullable();
                $table->date('trans_date')->nullable();
                $table->char('registration_h_id', 36)->nullable();
                $table->char('desc_pay_mode', 50)->nullable();
                $table->char('name_salesman', 100)->nullable();
                $table->char('reg_course_h_id', 36)->nullable();
                $table->char('reg_promo_h_id', 36)->nullable();
                $table->decimal('reg_course_fee_d', 10, 2)->nullable();
                $table->decimal('reg_amount_due_d', 10, 2)->nullable();
                $table->decimal('reg_amount_discount_d', 10, 2)->nullable();
                $table->decimal('reg_arr_discount', 10, 2)->nullable();
                $table->decimal('reg_amount_paid_d', 10, 2)->nullable();
                $table->text('reg_remarks')->nullable();
                $table->char('or_no', 20)->nullable();
                $table->date('or_date')->nullable();
                $table->char('name_bank', 100)->nullable();
                $table->text('bank_acct_name')->nullable();
                $table->text('bank_acct_num')->nullable();
                $table->char('check_no', 50)->nullable();
                $table->date('check_date')->nullable();
                $table->char('personal', 1)->nullable();
                $table->text('p_remarks')->nullable();
                $table->char('bank_account_id', 36)->nullable();
                $table->char('p_currency', 3)->nullable();
                $table->decimal('p_usd_rate', 10, 2)->nullable();
                $table->decimal('p_amount_due', 10, 2)->nullable();
                $table->decimal('p_amount_paid', 10, 2)->nullable();
                $table->char('payment_h_id', 36)->nullable();
                $table->decimal('p_wtax', 10, 2)->nullable();
                $table->decimal('p_amt_discount_d', 10, 2)->nullable();
                $table->decimal('p_admin_fees_item', 10, 2)->nullable();
                $table->decimal('p_food', 10, 2)->nullable();
                $table->decimal('p_hotel', 10, 2)->nullable();
                $table->decimal('p_transpo', 10, 2)->nullable();
                $table->decimal('p_bank_charges', 10, 2)->nullable();
                $table->char('p_particulars', 100)->nullable();
                $table->char('p_deb_gl_account_id', 36)->nullable();
                $table->decimal('p_deb_amount', 10, 2)->nullable();
                $table->char('p_cred_gl_account_id', 36)->nullable();
                $table->decimal('p_cred_amount', 10, 2)->nullable();
            });
        }

        if (!Schema::hasTable('customer_h_moa')) {
            Schema::create('customer_h_moa', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('moa_no', 20);
                $table->char('customer_h_id', 36);
                $table->text('pay_terms');
                $table->date('effectivity_start')->nullable();
                $table->date('effectivity_end')->nullable();
                $table->text('file_name')->nullable();
            });
        }

        if (!Schema::hasTable('customer_h_plan')) {
            Schema::create('customer_h_plan', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('customer_h_id', 36);
                $table->text('file_name');
            });
        }

        if (!Schema::hasTable('customer_h_principal')) {
            Schema::create('customer_h_principal', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('customer_h_id', 36);
                $table->char('principal_id', 36);
            });
        }

        if (!Schema::hasTable('customer_h_salesman')) {
            Schema::create('customer_h_salesman', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('customer_h_id', 36);
                $table->char('salesman_id', 36);
                $table->date('as_of')->nullable();
                $table->text('remarks')->nullable();
                $table->char('updated_by', 36)->nullable();
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('customer_h_student')) {
            Schema::create('customer_h_student', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('student_id', 36);
                $table->char('rank_id', 36)->nullable();
                $table->char('customer_h_id', 36);
                $table->char('customer_d_id', 36)->nullable();
                $table->date('as_of')->nullable();
                $table->char('updated_by', 36)->nullable();
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('customer_h_vessel')) {
            Schema::create('customer_h_vessel', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('vessel_name', 100);
                $table->char('customer_h_id', 36);
            });
        }

        if (!Schema::hasTable('customer_h_vessel_type')) {
            Schema::create('customer_h_vessel_type', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('customer_h_id', 36);
                $table->char('vessel_type_id', 36);
                $table->integer('vessel_cnt')->nullable();
            });
        }

        if (!Schema::hasTable('employee_deduction')) { Schema::create('employee_deduction', fn (Blueprint $table) => $this->payrollAmountTable($table, 'deduction_id')); }
        if (!Schema::hasTable('employee_income')) { Schema::create('employee_income', fn (Blueprint $table) => $this->payrollAmountTable($table, 'income_id')); }

        if (!Schema::hasTable('employee_leave_type')) {
            Schema::create('employee_leave_type', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('code_employee_leave_type', 20);
                $table->char('desc_employee_leave_type', 100)->default('');
                $table->char('employee_id', 36)->default('');
                $table->char('leave_type_id', 36)->default('');
                $table->date('as_of')->nullable();
                $table->decimal('credit', 10, 2)->default(0);
                $table->char('login_id', 36)->default('');
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('employee_leave_type_record')) {
            Schema::create('employee_leave_type_record', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->date('date_leave')->nullable();
                $table->char('employee_id', 36)->default('');
                $table->char('leave_type_id', 36)->default('');
                $table->decimal('qty', 10, 2)->default(1);
                $table->date('requested')->nullable();
                $table->date('approved')->nullable();
                $table->char('approved_by_id', 36)->default('');
                $table->char('login_id', 36)->default('');
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('employee_loan')) {
            Schema::create('employee_loan', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('code_employee_loan', 20);
                $table->char('desc_employee_loan', 100)->default('');
                $table->char('employee_id', 36)->default('');
                $table->char('loan_id', 36)->default('');
                $table->decimal('amount', 10, 2)->default(0);
                $table->char('login_id', 36)->default('');
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('employee_overtime')) {
            Schema::create('employee_overtime', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->date('date_ot')->nullable();
                $table->char('employee_id', 36)->default('');
                $table->char('from_time', 5)->default('00:00');
                $table->char('to_time', 5)->default('00:00');
                $table->char('overtime_id', 36)->default('');
                $table->decimal('multiplier', 10, 2)->default(1.25);
                $table->decimal('hrs_ot', 10, 2)->default(0);
                $table->date('requested')->nullable();
                $table->char('login_id', 36)->default('');
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('employee_pay')) {
            Schema::create('employee_pay', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('payroll_id', 36);
                $table->char('employee_id', 36)->default('');
                foreach (['basic', 'ot_pay', 'other_income', 'gross_pay', 'wtax', 'sss', 'phic', 'hdmf'] as $column) {
                    $table->decimal($column, 10, 2)->default(0);
                }
                $table->char('login_id', 36)->default('');
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('employee_time_record')) {
            Schema::create('employee_time_record', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('employee_id', 36)->default('');
                $table->date('from_date')->nullable();
                $table->date('to_date')->nullable();
                $table->date('payroll_date')->nullable();
                $table->decimal('days_abs', 10, 2)->default(0);
                $table->decimal('hrs_late', 10, 2)->default(0);
                $table->decimal('hrs_ut', 10, 2)->default(0);
                $table->char('login_id', 36)->default('');
                $table->char('last_update', 20)->default('');
            });
        }

        if (!Schema::hasTable('fixed_asset_item')) {
            Schema::create('fixed_asset_item', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('prop_code', 20);
                $table->char('fixed_asset_id', 36);
                $table->char('serial_no', 50)->nullable();
                $table->date('date_acquired')->nullable();
                $table->decimal('acquisition_cost', 10, 2)->nullable();
                $table->integer('warranty_days')->nullable();
                $table->integer('expiry_days')->nullable();
                $table->date('expiry_date')->nullable();
                $table->integer('useful_life')->nullable();
                $table->decimal('salvage_value', 10, 2)->nullable();
                $table->char('login_id', 36)->nullable();
                $table->char('last_update', 20)->default('');
                $table->char('item_remarks', 100)->default('');
                $table->char('fa_issued_to_id', 36)->nullable();
                $table->char('fa_location_id', 36)->nullable();
                $table->char('model', 50)->nullable();
                $table->char('p_order_h_id', 36)->nullable();
            });
        }

        if (!Schema::hasTable('fixed_asset_item_location')) {
            Schema::create('fixed_asset_item_location', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('fixed_asset_item_id', 36);
                $table->date('as_of')->nullable();
                $table->char('location_id', 36)->nullable();
                $table->char('room_h_id', 36)->nullable();
                $table->char('employee_id', 36)->nullable();
                $table->char('department_id', 36)->nullable();
            });
        }

        if (!Schema::hasTable('fixed_asset_maint_item')) {
            Schema::create('fixed_asset_maint_item', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('fixed_asset_id', 36);
                $table->char('maint_item', 100);
                $table->integer('freq_days')->default(0);
                $table->char('unit', 10)->default('DAY');
                $table->decimal('unit_qty', 10, 2)->default(1);
                $table->char('internal', 1)->default('N');
            });
        }

        if (!Schema::hasTable('gl_account_department')) {
            Schema::create('gl_account_department', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('gl_account_id', 36);
                $table->char('department_id', 36);
                $table->integer('prio_no')->default(99);
            });
        }

        if (!Schema::hasTable('item_bal')) {
            Schema::create('item_bal', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('item_id', 36);
                $table->date('as_of')->nullable();
                $table->char('unit', 10)->default('PC');
                $table->decimal('bal', 10, 2)->default(0);
                $table->decimal('on_order', 10, 2)->default(0);
                $table->char('department_id', 36)->default('');
            });
        }

        if (!Schema::hasTable('login_type_menu')) {
            Schema::create('login_type_menu', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('menu_id', 36);
                $table->char('login_type_id', 36);
                $table->integer('prio')->default(99);
            });
        }

        if (!Schema::hasTable('login_type_menu_item')) {
            Schema::create('login_type_menu_item', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('menu_item_id', 36);
                $table->char('login_type_id', 36);
                $table->integer('prio')->default(99);
            });
        }

        if (!Schema::hasTable('p_order_d_journal')) { Schema::create('p_order_d_journal', fn (Blueprint $table) => $this->journalLinkTable($table, 'p_order_h_id')); }

        if (!Schema::hasTable('p_order_h_pay')) {
            Schema::create('p_order_h_pay', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->date('date_pay')->nullable();
                $table->decimal('amount_pay', 10, 2)->nullable();
                $table->char('p_order_h_id', 36);
            });
        }

        if (!Schema::hasTable('p_requisition_h_supplier')) {
            Schema::create('p_requisition_h_supplier', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('p_requisition_h_id', 36);
                $table->char('supplier_id', 36);
                $table->decimal('price_quote', 10, 2)->nullable();
                $table->char('notes', 100)->nullable();
                $table->char('rec_supplier', 1)->default('N');
                $table->char('rec_reason', 100)->default('');
            });
        }

        if (!Schema::hasTable('p_requisition_supplier')) {
            Schema::create('p_requisition_supplier', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->char('p_requisition_h_id', 36);
                $table->char('supplier_id', 36)->nullable();
                $table->char('item_id', 36)->nullable();
                $table->decimal('qty', 10, 2)->default(1);
                $table->decimal('unit_cost', 10, 2)->default(1);
                $table->decimal('discount', 10, 2)->default(0);
            });
        }

        if (!Schema::hasTable('payment_d_journal')) { Schema::create('payment_d_journal', fn (Blueprint $table) => $this->journalLinkTable($table, 'payment_h_id')); }
        if (!Schema::hasTable('soa_d_journal')) { Schema::create('soa_d_journal', fn (Blueprint $table) => $this->journalLinkTable($table, 'soa_h_id')); }

        if (!Schema::hasTable('soa_h_other')) {
            Schema::create('soa_h_other', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->text('particulars');
                $table->char('deb_gl_account_id', 36)->nullable();
                $table->decimal('deb_amount', 10, 2)->default(0);
                $table->char('cred_gl_account_id', 36)->nullable();
                $table->decimal('cred_amount', 10, 2)->default(0);
                $table->char('soa_h_id', 36);
            });
        }

        if (!Schema::hasTable('supplier_pay_to')) {
            Schema::create('supplier_pay_to', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->text('name_pay_to')->nullable();
                $table->char('default_pay_to', 1)->default('Y');
                $table->char('supplier_id', 36);
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse([
            'course_item', 'course_item_d', 'course_d', 'course_d_d', 'course_h_assess',
            'course_h_file_access', 'course_h_photo', 'customer_h_attention', 'customer_h_bill_to',
            'customer_h_flag_reg', 'customer_h_group', 'customer_h_ledger', 'customer_h_moa',
            'customer_h_plan', 'customer_h_principal', 'customer_h_salesman', 'customer_h_student',
            'customer_h_vessel', 'customer_h_vessel_type', 'employee_deduction', 'employee_income',
            'employee_leave_type', 'employee_leave_type_record', 'employee_loan', 'employee_overtime',
            'employee_pay', 'employee_time_record', 'fixed_asset_item', 'fixed_asset_item_location',
            'fixed_asset_maint_item', 'gl_account_department', 'item_bal', 'login_type_menu',
            'login_type_menu_item', 'p_order_d_journal', 'p_order_h_pay', 'p_requisition_h_supplier',
            'p_requisition_supplier', 'payment_d_journal', 'soa_d_journal', 'soa_h_other',
            'supplier_pay_to',
        ]) as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function payrollAmountTable(Blueprint $table, string $typeColumn): void
    {
        $table->uuid('id')->primary();
        $table->date('payroll_date')->nullable();
        $table->char('employee_id', 36)->default('');
        $table->char($typeColumn, 36)->default('');
        $table->decimal('amount', 10, 2)->default(0);
        $table->char('login_id', 36)->default('');
        $table->char('last_update', 20)->default('');
    }

    private function journalLinkTable(Blueprint $table, string $parentColumn): void
    {
        $table->uuid('id')->primary();
        $table->char('deb_gl_account_id', 36)->nullable();
        $table->decimal('deb_amount', 10, 2)->nullable();
        $table->char('cred_gl_account_id', 36)->nullable();
        $table->decimal('cred_amount', 10, 2)->nullable();
        $table->char('journal_h_id', 36)->nullable();
        $table->char($parentColumn, 36);
    }
};
