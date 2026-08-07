<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('course_h')) {
            Schema::create('course_h', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('code_course_h', 20)->unique();
            $table->char('desc_course_h', 200)->nullable();
            $table->uuid('course_category_id')->nullable();
            $table->decimal('no_of_days', 10, 2)->nullable();
            $table->integer('max_students')->nullable();
            $table->integer('min_students')->nullable();
            $table->text('cert_course_title')->nullable();
            $table->text('cert_body_text')->nullable();
            $table->integer('cert_font_size')->nullable();
            $table->text('remarks')->nullable();
            $table->char('on_hold', 1)->default('N');
            $table->decimal('std_fee', 10, 2)->default(0);
            $table->decimal('max_discount', 10, 2)->default(0);
            $table->char('allow_promo', 1)->default('Y');
            $table->uuid('updated_by')->nullable();
            $table->char('last_update', 20)->default('');
            $table->decimal('non_mem_rate', 10, 2)->nullable();
            $table->decimal('mem_rate', 10, 2)->nullable();
            $table->decimal('cash_inc', 10, 2)->nullable();
            $table->text('report_file')->nullable();
            $table->char('group_name', 100)->nullable();
            $table->char('doc_id', 20)->nullable();
            $table->integer('no_of_hours')->nullable();
            $table->char('w_sat', 1)->default('N');
            $table->text('cert_body_header')->nullable();
            $table->char('tcroa', 20)->nullable();
            $table->char('align', 1)->default('C');
            $table->decimal('dollar_rate', 10, 2)->nullable();
            $table->uuid('deb_gl_account_id')->nullable();
            $table->uuid('cred_gl_account_id')->nullable();
            $table->char('align_h', 1)->default('C');
            $table->text('modules')->nullable();
            $table->char('in_quota', 1)->default('Y');
            $table->uuid('acctng_course_cat_id')->nullable();
            $table->char('furuno', 1)->default('N');
            $table->char('danish', 1)->default('N');
            $table->char('dollar', 1)->default('N');
            $table->char('active', 1)->default('Y');
            $table->text('desc_short')->nullable();
            $table->char('featured', 1)->default('N');
            $table->char('w_srn', 1)->default('N');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('course_h');
    }
};
