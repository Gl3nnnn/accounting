<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $created = [];

        foreach ($this->tables() as $table => $sql) {
            if (! Schema::hasTable($table)) {
                DB::unprepared($this->sqlForCurrentDriver($sql));
                $created[] = $table;
            }
        }

        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        foreach ($created as $table) {
            foreach ($this->indexes()[$table] ?? [] as $sql) {
                DB::unprepared($sql);
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse(array_keys($this->tables())) as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function sqlForCurrentDriver(string $sql): string
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            return $sql;
        }

        $sql = preg_replace('/\)\s+ENGINE=.*;$/s', ');', $sql) ?? $sql;
        $sql = str_replace('`', '"', $sql);

        return $sql;
    }

    /**
     * MySQL primary keys and indexes copied from db/iloilo1.sql.
     *
     * @return array<string, array<int, string>>
     */
    private function indexes(): array
    {
        return [
            'about_photo' => [
                <<<'SQL'
ALTER TABLE `about_photo`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'accreditation_d' => [
                <<<'SQL'
ALTER TABLE `accreditation_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `accreditation_h_id_2` (`accreditation_h_id`);
SQL,
            ],
            'accreditation_h' => [
                <<<'SQL'
ALTER TABLE `accreditation_h`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'activity_plan' => [
                <<<'SQL'
ALTER TABLE `activity_plan`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'admin_act' => [
                <<<'SQL'
ALTER TABLE `admin_act`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'admin_act_photo' => [
                <<<'SQL'
ALTER TABLE `admin_act_photo`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'admin_budget' => [
                <<<'SQL'
ALTER TABLE `admin_budget`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'ads_d' => [
                <<<'SQL'
ALTER TABLE `ads_d`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'ads_h' => [
                <<<'SQL'
ALTER TABLE `ads_h`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'advertiser' => [
                <<<'SQL'
ALTER TABLE `advertiser`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'arrangement' => [
                <<<'SQL'
ALTER TABLE `arrangement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_h_id` (`customer_h_id`),
  ADD KEY `customer_d_id` (`customer_d_id`),
  ADD KEY `course_h_id` (`course_h_id`);
SQL,
            ],
            'ass_item' => [
                <<<'SQL'
ALTER TABLE `ass_item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `desc_ass_item` (`desc_ass_item`);
SQL,
            ],
            'ass_salesman' => [
                <<<'SQL'
ALTER TABLE `ass_salesman`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'bank' => [
                <<<'SQL'
ALTER TABLE `bank`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_bank` (`code_bank`);
SQL,
            ],
            'billing_summary' => [
                <<<'SQL'
ALTER TABLE `billing_summary`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'bp_monitor' => [
                <<<'SQL'
ALTER TABLE `bp_monitor`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'budget_item' => [
                <<<'SQL'
ALTER TABLE `budget_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_item_2` (`code_item`);
SQL,
            ],
            'careers_ad' => [
                <<<'SQL'
ALTER TABLE `careers_ad`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'careers_ad_reply' => [
                <<<'SQL'
ALTER TABLE `careers_ad_reply`
  ADD PRIMARY KEY (`id`),
  ADD KEY `careers_ad_id_2` (`careers_ad_id`);
SQL,
            ],
            'careers_photo' => [
                <<<'SQL'
ALTER TABLE `careers_photo`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'certificate' => [
                <<<'SQL'
ALTER TABLE `certificate`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificate_no` (`certificate_no`),
  ADD KEY `student_id_2` (`student_id`),
  ADD KEY `course_h_id_2` (`course_h_id`),
  ADD KEY `schedule_h_id_2` (`schedule_h_id`);
SQL,
            ],
            'city' => [
                <<<'SQL'
ALTER TABLE `city`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name_city` (`name_city`);
SQL,
            ],
            'contact_info' => [
                <<<'SQL'
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'country' => [
                <<<'SQL'
ALTER TABLE `country`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name_country` (`name_country`);
SQL,
            ],
            'deduction' => [
                <<<'SQL'
ALTER TABLE `deduction`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_deduction` (`code_deduction`);
SQL,
            ],
            'deletion_log' => [
                <<<'SQL'
ALTER TABLE `deletion_log`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'equipment' => [
                <<<'SQL'
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_equipment_2` (`code_equipment`);
SQL,
            ],
            'fa_disposal' => [
                <<<'SQL'
ALTER TABLE `fa_disposal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'fa_disposal_req' => [
                <<<'SQL'
ALTER TABLE `fa_disposal_req`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'fa_issued_to' => [
                <<<'SQL'
ALTER TABLE `fa_issued_to`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fa_location' => [
                <<<'SQL'
ALTER TABLE `fa_location`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name_location` (`name_location`);
SQL,
            ],
            'fa_p_req' => [
                <<<'SQL'
ALTER TABLE `fa_p_req`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'fa_service' => [
                <<<'SQL'
ALTER TABLE `fa_service`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'fa_service_req' => [
                <<<'SQL'
ALTER TABLE `fa_service_req`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'fa_trans' => [
                <<<'SQL'
ALTER TABLE `fa_trans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'fa_trans_req' => [
                <<<'SQL'
ALTER TABLE `fa_trans_req`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`);
SQL,
            ],
            'facility_d' => [
                <<<'SQL'
ALTER TABLE `facility_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facility_h_id` (`facility_h_id`);
SQL,
            ],
            'facility_h' => [
                <<<'SQL'
ALTER TABLE `facility_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `title_facility_h` (`title_facility_h`);
SQL,
            ],
            'feedback' => [
                <<<'SQL'
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `date_posted` (`date_posted`),
  ADD KEY `sender` (`sender`);
SQL,
            ],
            'flag_reg' => [
                <<<'SQL'
ALTER TABLE `flag_reg`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_flag_reg_2` (`code_flag_reg`);
SQL,
            ],
            'fs_bal_sht' => [
                <<<'SQL'
ALTER TABLE `fs_bal_sht`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_cash_flow_d' => [
                <<<'SQL'
ALTER TABLE `fs_cash_flow_d`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_cash_flow_h' => [
                <<<'SQL'
ALTER TABLE `fs_cash_flow_h`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_cust_ledger' => [
                <<<'SQL'
ALTER TABLE `fs_cust_ledger`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_gl_ledger' => [
                <<<'SQL'
ALTER TABLE `fs_gl_ledger`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_inc_stmnt' => [
                <<<'SQL'
ALTER TABLE `fs_inc_stmnt`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_income' => [
                <<<'SQL'
ALTER TABLE `fs_income`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_ret_earn' => [
                <<<'SQL'
ALTER TABLE `fs_ret_earn`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'fs_sup_ledger' => [
                <<<'SQL'
ALTER TABLE `fs_sup_ledger`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'gallery' => [
                <<<'SQL'
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'gallery_photo' => [
                <<<'SQL'
ALTER TABLE `gallery_photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_id_2` (`gallery_id`);
SQL,
            ],
            'grades' => [
                <<<'SQL'
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'grading_table_d' => [
                <<<'SQL'
ALTER TABLE `grading_table_d`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'grading_table_h' => [
                <<<'SQL'
ALTER TABLE `grading_table_h`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'home_photo' => [
                <<<'SQL'
ALTER TABLE `home_photo`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'income' => [
                <<<'SQL'
ALTER TABLE `income`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_income` (`code_income`);
SQL,
            ],
            'instructor_d' => [
                <<<'SQL'
ALTER TABLE `instructor_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `instructor_h_id` (`instructor_h_id`),
  ADD KEY `course_h_id` (`course_h_id`);
SQL,
            ],
            'instructor_h' => [
                <<<'SQL'
ALTER TABLE `instructor_h`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login_name` (`login_name`),
  ADD KEY `code_instructor` (`code_instructor`),
  ADD KEY `lname` (`lname`),
  ADD KEY `login_type_id` (`login_type_id`),
  ADD KEY `rank_id` (`rank_id`);
SQL,
            ],
            'jfield' => [
                <<<'SQL'
ALTER TABLE `jfield`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'jfield_login_type' => [
                <<<'SQL'
ALTER TABLE `jfield_login_type`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'jtable' => [
                <<<'SQL'
ALTER TABLE `jtable`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_name` (`table_name`);
SQL,
            ],
            'jtable_login_type' => [
                <<<'SQL'
ALTER TABLE `jtable_login_type`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'jtable_rule' => [
                <<<'SQL'
ALTER TABLE `jtable_rule`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'know_level' => [
                <<<'SQL'
ALTER TABLE `know_level`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_know_level_2` (`code_know_level`);
SQL,
            ],
            'leave_type' => [
                <<<'SQL'
ALTER TABLE `leave_type`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_leave_type` (`code_leave_type`);
SQL,
            ],
            'loan' => [
                <<<'SQL'
ALTER TABLE `loan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_loan` (`code_loan`);
SQL,
            ],
            'm_browse_table_header' => [
                <<<'SQL'
ALTER TABLE `m_browse_table_header`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `header_key` (`field_name`,`table_name`);
SQL,
            ],
            'm_child_table' => [
                <<<'SQL'
ALTER TABLE `m_child_table`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'm_field' => [
                <<<'SQL'
ALTER TABLE `m_field`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `field_key` (`field_name`,`table_name`);
SQL,
            ],
            'm_foreign_field' => [
                <<<'SQL'
ALTER TABLE `m_foreign_field`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `foreign_key` (`field_name`,`table_name`);
SQL,
            ],
            'm_form_search' => [
                <<<'SQL'
ALTER TABLE `m_form_search`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `form_search_key` (`field_name`,`table_name`);
SQL,
            ],
            'm_table' => [
                <<<'SQL'
ALTER TABLE `m_table`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'market_expense' => [
                <<<'SQL'
ALTER TABLE `market_expense`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expense_item_id_2` (`expense_item_id`);
SQL,
            ],
            'marketing_item' => [
                <<<'SQL'
ALTER TABLE `marketing_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_item_2` (`code_item`);
SQL,
            ],
            'marketing_item_stock_card' => [
                <<<'SQL'
ALTER TABLE `marketing_item_stock_card`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'media' => [
                <<<'SQL'
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_name` (`company_name`);
SQL,
            ],
            'membership' => [
                <<<'SQL'
ALTER TABLE `membership`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'membership_d' => [
                <<<'SQL'
ALTER TABLE `membership_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_h_id_2` (`course_h_id`);
SQL,
            ],
            'membership_h' => [
                <<<'SQL'
ALTER TABLE `membership_h`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'menu' => [
                <<<'SQL'
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'menu_item' => [
                <<<'SQL'
ALTER TABLE `menu_item`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'mission_photo' => [
                <<<'SQL'
ALTER TABLE `mission_photo`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'mtax_d' => [
                <<<'SQL'
ALTER TABLE `mtax_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mtax_h_id` (`mtax_h_id`);
SQL,
            ],
            'mtax_h' => [
                <<<'SQL'
ALTER TABLE `mtax_h`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `CODE` (`code_mtax_h`),
  ADD KEY `DESCRIPTOR` (`desc_mtax_h`);
SQL,
            ],
            'news' => [
                <<<'SQL'
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'news_comment' => [
                <<<'SQL'
ALTER TABLE `news_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `news_id_2` (`news_id`);
SQL,
            ],
            'news_photo' => [
                <<<'SQL'
ALTER TABLE `news_photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `news_id_2` (`news_id`);
SQL,
            ],
            'objective' => [
                <<<'SQL'
ALTER TABLE `objective`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `description` (`description`);
SQL,
            ],
            'old_course' => [
                <<<'SQL'
ALTER TABLE `old_course`
  ADD PRIMARY KEY (`CourseID`);
SQL,
                <<<'SQL'
ALTER TABLE `old_course`
  MODIFY `CourseID` int NOT NULL AUTO_INCREMENT;
SQL,
            ],
            'old_schedule' => [
                <<<'SQL'
ALTER TABLE `old_schedule`
  ADD PRIMARY KEY (`CourseBatchID`);
SQL,
                <<<'SQL'
ALTER TABLE `old_schedule`
  MODIFY `CourseBatchID` int NOT NULL AUTO_INCREMENT;
SQL,
            ],
            'old_student' => [
                <<<'SQL'
ALTER TABLE `old_student`
  ADD PRIMARY KEY (`StudentID`);
SQL,
                <<<'SQL'
ALTER TABLE `old_student`
  MODIFY `StudentID` int NOT NULL AUTO_INCREMENT;
SQL,
            ],
            'old_student_course' => [
                <<<'SQL'
ALTER TABLE `old_student_course`
  ADD PRIMARY KEY (`StudentCourseID`);
SQL,
                <<<'SQL'
ALTER TABLE `old_student_course`
  MODIFY `StudentCourseID` int NOT NULL AUTO_INCREMENT;
SQL,
            ],
            'organization' => [
                <<<'SQL'
ALTER TABLE `organization`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'overtime' => [
                <<<'SQL'
ALTER TABLE `overtime`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `desc_overtime` (`desc_overtime`);
SQL,
            ],
            'package_d' => [
                <<<'SQL'
ALTER TABLE `package_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `package_h_id` (`package_h_id`);
SQL,
            ],
            'package_h' => [
                <<<'SQL'
ALTER TABLE `package_h`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_no` (`ref_no`),
  ADD KEY `customer_h_id` (`customer_h_id`);
SQL,
            ],
            'page' => [
                <<<'SQL'
ALTER TABLE `page`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `file_name` (`file_name`),
  ADD UNIQUE KEY `file_desc` (`file_desc`);
SQL,
            ],
            'page_access' => [
                <<<'SQL'
ALTER TABLE `page_access`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`),
  ADD KEY `login_type_id` (`login_type_id`);
SQL,
            ],
            'page_contents' => [
                <<<'SQL'
ALTER TABLE `page_contents`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'pagibig' => [
                <<<'SQL'
ALTER TABLE `pagibig`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'partner' => [
                <<<'SQL'
ALTER TABLE `partner`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company` (`company`);
SQL,
            ],
            'pay_group' => [
                <<<'SQL'
ALTER TABLE `pay_group`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_pay_group` (`code_pay_group`);
SQL,
            ],
            'pay_mode' => [
                <<<'SQL'
ALTER TABLE `pay_mode`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_pay_mode_2` (`code_pay_mode`);
SQL,
            ],
            'payroll' => [
                <<<'SQL'
ALTER TABLE `payroll`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'petty_cash' => [
                <<<'SQL'
ALTER TABLE `petty_cash`
  ADD PRIMARY KEY (`id`),
  ADD KEY `released_to_id` (`released_to_id`),
  ADD KEY `released_by_id` (`released_by_id`),
  ADD KEY `login_id` (`login_id`),
  ADD KEY `customer_h_id` (`customer_h_id`),
  ADD KEY `released_to_id_2` (`released_to_id`),
  ADD KEY `released_by_id_2` (`released_by_id`),
  ADD KEY `login_id_2` (`login_id`),
  ADD KEY `customer_h_id_2` (`customer_h_id`);
SQL,
            ],
            'petty_cash_customer_h' => [
                <<<'SQL'
ALTER TABLE `petty_cash_customer_h`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'philhealth' => [
                <<<'SQL'
ALTER TABLE `philhealth`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'ppe_issuance' => [
                <<<'SQL'
ALTER TABLE `ppe_issuance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedule_h_id` (`schedule_h_id`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `student_id` (`student_id`);
SQL,
            ],
            'principal' => [
                <<<'SQL'
ALTER TABLE `principal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_principal_2` (`code_principal`);
SQL,
            ],
            'profile_photo' => [
                <<<'SQL'
ALTER TABLE `profile_photo`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'promo_d' => [
                <<<'SQL'
ALTER TABLE `promo_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promo_h_id` (`promo_h_id`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `course_category_id` (`course_category_id`),
  ADD KEY `promo_h_id_2` (`promo_h_id`),
  ADD KEY `course_h_id_2` (`course_h_id`),
  ADD KEY `course_category_id_2` (`course_category_id`);
SQL,
            ],
            'promo_expense' => [
                <<<'SQL'
ALTER TABLE `promo_expense`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promo_h_id_2` (`promo_h_id`),
  ADD KEY `promo_h_id` (`promo_h_id`),
  ADD KEY `promo_h_id_3` (`promo_h_id`);
SQL,
            ],
            'promo_h' => [
                <<<'SQL'
ALTER TABLE `promo_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_promo_h_2` (`code_promo_h`),
  ADD KEY `code_promo_h` (`code_promo_h`),
  ADD KEY `login_id` (`login_id`),
  ADD KEY `login_id_2` (`login_id`);
SQL,
            ],
            'promo_h_photo' => [
                <<<'SQL'
ALTER TABLE `promo_h_photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promo_h_id_2` (`promo_h_id`),
  ADD KEY `promo_h_id` (`promo_h_id`),
  ADD KEY `promo_h_id_3` (`promo_h_id`);
SQL,
            ],
            'province' => [
                <<<'SQL'
ALTER TABLE `province`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name_province` (`name_province`);
SQL,
            ],
            'rank' => [
                <<<'SQL'
ALTER TABLE `rank`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_rank_2` (`code_rank`),
  ADD KEY `code_rank` (`code_rank`);
SQL,
            ],
            'registration_d' => [
                <<<'SQL'
ALTER TABLE `registration_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_h_id` (`registration_h_id`),
  ADD KEY `schedule_h_id` (`schedule_h_id`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `promo_h_id` (`promo_h_id`),
  ADD KEY `package_h_id` (`package_h_id`);
SQL,
            ],
            'registration_h' => [
                <<<'SQL'
ALTER TABLE `registration_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `customer_h_id` (`customer_h_id`),
  ADD KEY `customer_d_id` (`customer_d_id`),
  ADD KEY `bank_id` (`bank_id`),
  ADD KEY `pay_mode_id` (`pay_mode_id`),
  ADD KEY `salesman_id` (`salesman_id`),
  ADD KEY `rank_id` (`rank_id`);
SQL,
            ],
            'reimbursement' => [
                <<<'SQL'
ALTER TABLE `reimbursement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_id` (`salesman_id`),
  ADD KEY `customer_h_id` (`customer_h_id`),
  ADD KEY `login_id` (`login_id`);
SQL,
            ],
            'remedial' => [
                <<<'SQL'
ALTER TABLE `remedial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `schedule_h_id` (`schedule_h_id`),
  ADD KEY `instructor_h_id` (`instructor_h_id`),
  ADD KEY `orig_schedule_h_id` (`orig_schedule_h_id`);
SQL,
            ],
            'report_d' => [
                <<<'SQL'
ALTER TABLE `report_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_h_id` (`report_h_id`);
SQL,
            ],
            'report_h' => [
                <<<'SQL'
ALTER TABLE `report_h`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'report_image' => [
                <<<'SQL'
ALTER TABLE `report_image`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_h_id` (`report_h_id`);
SQL,
            ],
            'report_xls_d' => [
                <<<'SQL'
ALTER TABLE `report_xls_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_xls_h_id` (`report_xls_h_id`);
SQL,
            ],
            'report_xls_h' => [
                <<<'SQL'
ALTER TABLE `report_xls_h`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_code` (`report_code`),
  ADD UNIQUE KEY `report_title` (`report_title`),
  ADD KEY `login_id` (`login_id`);
SQL,
            ],
            'reservation' => [
                <<<'SQL'
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedule_h_id` (`schedule_h_id`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `customer_h_id` (`customer_h_id`);
SQL,
            ],
            'rev_fund_d' => [
                <<<'SQL'
ALTER TABLE `rev_fund_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_id` (`salesman_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `rev_fund_h_id` (`rev_fund_h_id`),
  ADD KEY `petty_cash_id` (`petty_cash_id`);
SQL,
            ],
            'rev_fund_h' => [
                <<<'SQL'
ALTER TABLE `rev_fund_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `prepared_by_id` (`prepared_by_id`),
  ADD KEY `noted_by_id` (`noted_by_id`),
  ADD KEY `login_id` (`login_id`);
SQL,
            ],
            'room_d' => [
                <<<'SQL'
ALTER TABLE `room_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipment_id_2` (`equipment_id`),
  ADD KEY `room_h_id_2` (`room_h_id`),
  ADD KEY `equipment_id` (`equipment_id`),
  ADD KEY `room_h_id` (`room_h_id`);
SQL,
            ],
            'room_h' => [
                <<<'SQL'
ALTER TABLE `room_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_room_h` (`code_room_h`);
SQL,
            ],
            'sales_activity' => [
                <<<'SQL'
ALTER TABLE `sales_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_sales_activity_2` (`code_sales_activity`);
SQL,
            ],
            'sales_budget_d' => [
                <<<'SQL'
ALTER TABLE `sales_budget_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_id` (`salesman_id`),
  ADD KEY `gl_account_id` (`gl_account_id`),
  ADD KEY `sales_budget_h_id` (`sales_budget_h_id`);
SQL,
            ],
            'sales_budget_h' => [
                <<<'SQL'
ALTER TABLE `sales_budget_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gl_account_id` (`gl_account_id`),
  ADD KEY `login_id` (`login_id`);
SQL,
            ],
            'sales_target_d' => [
                <<<'SQL'
ALTER TABLE `sales_target_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_target_h_id_2` (`sales_target_h_id`),
  ADD KEY `course_h_id_2` (`course_h_id`),
  ADD KEY `sales_target_h_id` (`sales_target_h_id`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `salesman_id` (`salesman_id`);
SQL,
            ],
            'sales_target_h' => [
                <<<'SQL'
ALTER TABLE `sales_target_h`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'salesman' => [
                <<<'SQL'
ALTER TABLE `salesman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login_name` (`login_name`),
  ADD KEY `code_salesman_2` (`code_salesman`),
  ADD KEY `login_type_id_2` (`login_type_id`),
  ADD KEY `login_type_id` (`login_type_id`),
  ADD KEY `login_id` (`login_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `position_id` (`position_id`);
SQL,
            ],
            'salesman_activity' => [
                <<<'SQL'
ALTER TABLE `salesman_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_id` (`salesman_id`),
  ADD KEY `sales_activity_id` (`sales_activity_id`),
  ADD KEY `customer_h_id` (`customer_h_id`),
  ADD KEY `customer_d_id` (`customer_d_id`),
  ADD KEY `date_done` (`date_done`),
  ADD KEY `date_planned` (`date_planned`);
SQL,
            ],
            'salesman_expense_item' => [
                <<<'SQL'
ALTER TABLE `salesman_expense_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_id_2` (`salesman_id`),
  ADD KEY `expense_item_id_2` (`expense_item_id`),
  ADD KEY `salesman_id` (`salesman_id`),
  ADD KEY `expense_item_id` (`expense_item_id`),
  ADD KEY `charge_to_id` (`charge_to_id`);
SQL,
            ],
            'salesman_voucher' => [
                <<<'SQL'
ALTER TABLE `salesman_voucher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salesman_id_2` (`salesman_id`),
  ADD KEY `salesman_id` (`salesman_id`);
SQL,
            ],
            'schedule_d' => [
                <<<'SQL'
ALTER TABLE `schedule_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedule_h_id` (`schedule_h_id`),
  ADD KEY `instructor_h_d_id` (`instructor_h_d_id`),
  ADD KEY `room_h_d_id` (`room_h_d_id`),
  ADD KEY `course_item_id` (`course_item_id`),
  ADD KEY `sched_date` (`sched_date`);
SQL,
            ],
            'schedule_h' => [
                <<<'SQL'
ALTER TABLE `schedule_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_schedule_h` (`code_schedule_h`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `instructor_h_id` (`instructor_h_id`),
  ADD KEY `assessor_id` (`assessor_id`),
  ADD KEY `room_h_id` (`room_h_id`),
  ADD KEY `train_manager_id` (`train_manager_id`),
  ADD KEY `releas_asst_id` (`releas_asst_id`),
  ADD KEY `reg_super_id` (`reg_super_id`),
  ADD KEY `hr_manager_id` (`hr_manager_id`),
  ADD KEY `president_id` (`president_id`);
SQL,
            ],
            'signatory' => [
                <<<'SQL'
ALTER TABLE `signatory`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'sss' => [
                <<<'SQL'
ALTER TABLE `sss`
  ADD PRIMARY KEY (`id`);
SQL,
            ],
            'stax_d' => [
                <<<'SQL'
ALTER TABLE `stax_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stax_h_id` (`stax_h_id`);
SQL,
            ],
            'stax_h' => [
                <<<'SQL'
ALTER TABLE `stax_h`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `CODE` (`code_stax_h`),
  ADD KEY `DESCRIPTOR` (`desc_stax_h`);
SQL,
            ],
            'student' => [
                <<<'SQL'
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_no` (`student_no`),
  ADD KEY `fname` (`fname`),
  ADD KEY `lname` (`lname`),
  ADD KEY `rank_id` (`rank_id`),
  ADD KEY `customer_h_id` (`customer_h_id`);
SQL,
            ],
            'student_course_d' => [
                <<<'SQL'
ALTER TABLE `student_course_d`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_d_id` (`course_d_id`),
  ADD KEY `schedule_h_id` (`schedule_h_id`);
SQL,
            ],
            'student_course_h' => [
                <<<'SQL'
ALTER TABLE `student_course_h`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_h_id` (`course_h_id`),
  ADD KEY `registration_h_id` (`registration_h_id`),
  ADD KEY `registration_d_id` (`registration_d_id`),
  ADD KEY `schedule_h_id` (`schedule_h_id`),
  ADD KEY `remedial_id` (`remedial_id`),
  ADD KEY `rem_schedule_h_id` (`rem_schedule_h_id`);
SQL,
            ],
        ];
    }

    /**
     * Missing legacy tables copied from db/iloilo1.sql.
     *
     * @return array<string, string>
     */
    private function tables(): array
    {
        return [
            'about_photo' => <<<'SQL'
CREATE TABLE `about_photo` (
  `id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `caption` text,
  `post_until` date DEFAULT NULL,
  `priority` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'accreditation_d' => <<<'SQL'
CREATE TABLE `accreditation_d` (
  `id` char(36) NOT NULL,
  `file_name` text,
  `accreditation_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'accreditation_h' => <<<'SQL'
CREATE TABLE `accreditation_h` (
  `id` char(36) NOT NULL,
  `logo_file` text,
  `website` char(100) DEFAULT NULL,
  `org_desc` text,
  `priority` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'activity_plan' => <<<'SQL'
CREATE TABLE `activity_plan` (
  `id` char(36) NOT NULL,
  `yr_plan` int DEFAULT '2016',
  `mo_plan` int DEFAULT '1',
  `sales_activity_id` char(36) NOT NULL,
  `target_cnt` int DEFAULT '1',
  `actual_cnt` int DEFAULT '0',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT '',
  `activity_type` char(1) DEFAULT NULL,
  `visit_type` char(20) DEFAULT NULL,
  `salesman_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'admin_act' => <<<'SQL'
CREATE TABLE `admin_act` (
  `id` char(36) NOT NULL,
  `date_plan` date DEFAULT NULL,
  `date_done` date DEFAULT NULL,
  `desc_activity` text,
  `expense_amt` decimal(10,2) DEFAULT '0.00',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT '',
  `customer_h_id` char(36) DEFAULT NULL,
  `visit_type` char(20) DEFAULT NULL,
  `salesman_id` char(36) DEFAULT NULL,
  `cancel_date` date DEFAULT NULL,
  `time_done` char(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'admin_act_photo' => <<<'SQL'
CREATE TABLE `admin_act_photo` (
  `id` char(36) NOT NULL,
  `admin_act_id` char(36) DEFAULT NULL,
  `filename` char(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'admin_budget' => <<<'SQL'
CREATE TABLE `admin_budget` (
  `id` char(36) NOT NULL,
  `yr_plan` int DEFAULT '2016',
  `mo_plan` int DEFAULT '1',
  `budget_item_id` char(36) NOT NULL,
  `budget_amt` decimal(10,2) DEFAULT '0.00',
  `actual_amt` decimal(10,2) DEFAULT '0.00',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'ads_d' => <<<'SQL'
CREATE TABLE `ads_d` (
  `id` char(36) NOT NULL,
  `media_id` char(36) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `start_date_ads_d` date DEFAULT NULL,
  `end_date_ads_d` date DEFAULT NULL,
  `terms` text,
  `ads_h_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'ads_h' => <<<'SQL'
CREATE TABLE `ads_h` (
  `id` char(36) NOT NULL,
  `ref_no` char(20) NOT NULL,
  `desc_ads_h` text,
  `start_date_ads_h` date DEFAULT NULL,
  `end_date_ads_h` date DEFAULT NULL,
  `promo_h_id` char(36) DEFAULT NULL,
  `total_cost` decimal(10,2) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `filename` char(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'advertiser' => <<<'SQL'
CREATE TABLE `advertiser` (
  `id` char(36) NOT NULL,
  `company` char(100) DEFAULT NULL,
  `address` text NOT NULL,
  `email` text,
  `contact_nos` text,
  `rates` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'arrangement' => <<<'SQL'
CREATE TABLE `arrangement` (
  `id` char(36) NOT NULL,
  `customer_h_id` char(36) NOT NULL,
  `approved` char(1) DEFAULT 'N',
  `approved_date` date DEFAULT NULL,
  `disc_seafarers` decimal(10,2) DEFAULT NULL,
  `disc_company` decimal(10,2) DEFAULT NULL,
  `signatory` char(100) DEFAULT NULL,
  `bill_rate` char(10) DEFAULT NULL,
  `bill_cert` char(10) DEFAULT NULL,
  `collection_terms` int DEFAULT NULL,
  `sending` char(50) DEFAULT NULL,
  `customer_d_id` char(36) DEFAULT NULL,
  `course_h_id` char(36) DEFAULT NULL,
  `acct_contact` char(50) DEFAULT NULL,
  `seafarer_disc_cash_p` decimal(10,2) DEFAULT NULL,
  `seafarer_disc_cash_c` decimal(10,2) DEFAULT NULL,
  `company_disc_chrg_p` decimal(10,2) DEFAULT NULL,
  `company_disc_chrg_c` decimal(10,2) DEFAULT NULL,
  `seafarer_disc_cash_p_amt` decimal(10,2) DEFAULT NULL,
  `seafarer_disc_cash_c_amt` decimal(10,2) DEFAULT NULL,
  `company_disc_chrg_p_amt` decimal(10,2) DEFAULT NULL,
  `company_disc_chrg_c_amt` decimal(10,2) DEFAULT NULL,
  `arr_effectivity` date DEFAULT NULL,
  `rate_of_quota` decimal(10,2) DEFAULT NULL,
  `disc_seafarers_amt` decimal(10,2) DEFAULT NULL,
  `disc_company_amt` decimal(10,2) DEFAULT NULL,
  `course_h_fee` decimal(10,2) DEFAULT NULL,
  `mode` char(10) DEFAULT NULL,
  `filename_arr` char(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'ass_item' => <<<'SQL'
CREATE TABLE `ass_item` (
  `id` char(36) NOT NULL,
  `desc_ass_item` char(100) NOT NULL,
  `max_rate` decimal(10,2) DEFAULT NULL,
  `pass_rate` decimal(10,2) DEFAULT NULL,
  `min_rate` decimal(10,2) DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'ass_salesman' => <<<'SQL'
CREATE TABLE `ass_salesman` (
  `id` char(36) NOT NULL,
  `date_ass` date DEFAULT NULL,
  `mo_ass` int DEFAULT NULL,
  `yr_ass` int DEFAULT NULL,
  `ass_item_id` char(36) NOT NULL,
  `salesman_id` char(36) NOT NULL,
  `salesman_rate` decimal(10,2) DEFAULT NULL,
  `ass_result` char(10) DEFAULT NULL,
  `remarks` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'bank' => <<<'SQL'
CREATE TABLE `bank` (
  `id` char(36) NOT NULL,
  `code_bank` char(20) NOT NULL,
  `name_bank` char(100) DEFAULT NULL,
  `address` text NOT NULL,
  `remarks` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'billing_summary' => <<<'SQL'
CREATE TABLE `billing_summary` (
  `id` char(36) NOT NULL,
  `registration_h_id` char(36) DEFAULT '',
  `trans_date` date DEFAULT NULL,
  `desc_pay_mode` char(50) DEFAULT '',
  `student_name` char(200) DEFAULT '',
  `ae_name` char(100) DEFAULT '',
  `company` char(100) DEFAULT '',
  `registration_d_id` char(36) DEFAULT '',
  `code_course_h` char(20) DEFAULT '',
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `reg_course_fee_d` decimal(10,2) DEFAULT '0.00',
  `reg_amount_discount_d` decimal(10,2) DEFAULT '0.00',
  `reg_arr_discount` decimal(10,2) DEFAULT '0.00',
  `reg_amount_due_d` decimal(10,2) DEFAULT '0.00',
  `soa_h_id` char(36) DEFAULT '',
  `soa_d_id` char(36) DEFAULT '',
  `soa_no` char(10) DEFAULT '',
  `soa_date` date DEFAULT NULL,
  `soa_h_remarks` text,
  `dr_no` char(10) DEFAULT '',
  `soa_currency` char(3) DEFAULT 'PHP',
  `usd_rate` decimal(10,2) DEFAULT '0.00',
  `fleet` char(100) DEFAULT '',
  `soa_food` decimal(10,2) DEFAULT '0.00',
  `soa_hotel` decimal(10,2) DEFAULT '0.00',
  `soa_transpo` decimal(10,2) DEFAULT '0.00',
  `payment_h_id` char(36) DEFAULT '',
  `or_no` char(20) DEFAULT '',
  `or_date` date DEFAULT NULL,
  `or_admin_fees_item` decimal(10,2) DEFAULT '0.00',
  `or_wtax` decimal(10,2) DEFAULT '0.00',
  `or_amount_paid` decimal(10,2) DEFAULT '0.00',
  `check_no` char(50) DEFAULT '',
  `check_date` date DEFAULT NULL,
  `or_amount_due` decimal(10,2) DEFAULT '0.00',
  `or_amt_discount_d` decimal(10,2) DEFAULT '0.00',
  `reg_remarks` text,
  `soa_remarks` text,
  `date_received` date DEFAULT NULL,
  `received_by` char(50) DEFAULT '',
  `name_bill_to` text,
  `name_attention` text,
  `endorser` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'bp_monitor' => <<<'SQL'
CREATE TABLE `bp_monitor` (
  `id` char(36) NOT NULL,
  `schedule_h_id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `med_cert` char(50) DEFAULT NULL,
  `med_que` char(50) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `blood_press` char(10) DEFAULT NULL,
  `remarks` char(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'budget_item' => <<<'SQL'
CREATE TABLE `budget_item` (
  `id` char(36) NOT NULL,
  `code_item` char(20) NOT NULL,
  `desc_item` char(100) NOT NULL,
  `std_budget` decimal(10,2) DEFAULT '0.00',
  `max_budget` decimal(10,2) DEFAULT '0.00',
  `prio_no` int DEFAULT '1',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT '',
  `gl_account_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'careers_ad' => <<<'SQL'
CREATE TABLE `careers_ad` (
  `id` char(36) NOT NULL,
  `ad_title` char(100) NOT NULL,
  `ad_text` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'careers_ad_reply' => <<<'SQL'
CREATE TABLE `careers_ad_reply` (
  `id` char(36) NOT NULL,
  `email_address` char(100) NOT NULL,
  `comments` text NOT NULL,
  `careers_ad_id` char(36) NOT NULL,
  `attachment` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'careers_photo' => <<<'SQL'
CREATE TABLE `careers_photo` (
  `id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `caption` text,
  `post_until` date DEFAULT NULL,
  `priority` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'certificate' => <<<'SQL'
CREATE TABLE `certificate` (
  `id` char(36) NOT NULL,
  `certificate_no` char(50) NOT NULL,
  `registration_no` char(50) DEFAULT NULL,
  `student_id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `schedule_h_id` char(36) NOT NULL,
  `date_issued` date DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'city' => <<<'SQL'
CREATE TABLE `city` (
  `id` char(36) NOT NULL,
  `name_city` char(50) NOT NULL,
  `zip_code` char(10) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'contact_info' => <<<'SQL'
CREATE TABLE `contact_info` (
  `id` char(36) NOT NULL,
  `contact_name` char(100) NOT NULL,
  `contact_dept` char(100) DEFAULT NULL,
  `contact_nos` char(100) NOT NULL,
  `photo` text,
  `priority` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'country' => <<<'SQL'
CREATE TABLE `country` (
  `id` char(36) NOT NULL,
  `name_country` char(50) NOT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'deduction' => <<<'SQL'
CREATE TABLE `deduction` (
  `id` char(36) NOT NULL,
  `code_deduction` char(20) NOT NULL,
  `desc_deduction` char(100) DEFAULT '',
  `one_time` char(1) DEFAULT 'Y',
  `recurring` char(1) DEFAULT 'N',
  `amount` decimal(10,2) DEFAULT '0.00',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'deletion_log' => <<<'SQL'
CREATE TABLE `deletion_log` (
  `id` char(36) NOT NULL,
  `date_log` date NOT NULL,
  `time_log` char(5) NOT NULL,
  `table_name_id` char(36) NOT NULL,
  `login_id` char(36) NOT NULL,
  `record_contents` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'equipment' => <<<'SQL'
CREATE TABLE `equipment` (
  `id` char(36) NOT NULL,
  `code_equipment` char(20) NOT NULL,
  `desc_equipment` char(100) DEFAULT NULL,
  `remarks` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_disposal' => <<<'SQL'
CREATE TABLE `fa_disposal` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `date_disposal` date DEFAULT NULL,
  `book_value` decimal(10,2) DEFAULT NULL,
  `app_by_id` char(36) NOT NULL,
  `date_app` date DEFAULT NULL,
  `remarks` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `fixed_asset_item_id` char(36) NOT NULL,
  `req_by_id` char(36) DEFAULT '',
  `rec_by_id` char(36) DEFAULT '',
  `date_sched` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_disposal_req' => <<<'SQL'
CREATE TABLE `fa_disposal_req` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `date_req` date DEFAULT NULL,
  `book_value` decimal(10,2) DEFAULT NULL,
  `req_by_id` char(36) NOT NULL,
  `app_by_id` char(36) NOT NULL,
  `date_app` date DEFAULT NULL,
  `on_hold` char(1) DEFAULT 'N',
  `denied` char(1) DEFAULT 'N',
  `remarks` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `fixed_asset_item_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_issued_to' => <<<'SQL'
CREATE TABLE `fa_issued_to` (
  `id` char(36) NOT NULL,
  `name_issued_to` char(100) DEFAULT '',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'fa_location' => <<<'SQL'
CREATE TABLE `fa_location` (
  `id` char(36) NOT NULL,
  `name_location` char(50) NOT NULL,
  `building` char(20) DEFAULT 'MAIN',
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_p_req' => <<<'SQL'
CREATE TABLE `fa_p_req` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `date_req` date DEFAULT NULL,
  `fa_item_desc` text NOT NULL,
  `rec_supplier_1_id` char(36) DEFAULT NULL,
  `rec_supplier_2_id` char(36) DEFAULT NULL,
  `rec_supplier_3_id` char(36) DEFAULT NULL,
  `purpose` text,
  `req_by_id` char(36) NOT NULL,
  `app_by_id` char(36) NOT NULL,
  `date_app` date DEFAULT NULL,
  `on_hold` char(1) DEFAULT 'N',
  `denied` char(1) DEFAULT 'N',
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_service' => <<<'SQL'
CREATE TABLE `fa_service` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `date_service` date DEFAULT NULL,
  `supplier_id` char(36) DEFAULT NULL,
  `amount_due` decimal(10,2) DEFAULT NULL,
  `app_by_id` char(36) NOT NULL,
  `date_app` date DEFAULT NULL,
  `remarks` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `fixed_asset_item_id` char(36) NOT NULL,
  `req_by_id` char(36) DEFAULT '',
  `rec_by_id` char(36) DEFAULT '',
  `date_sched` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_service_req' => <<<'SQL'
CREATE TABLE `fa_service_req` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `date_req` date DEFAULT NULL,
  `rec_supplier_id` char(36) DEFAULT NULL,
  `budget` decimal(10,2) DEFAULT NULL,
  `req_by_id` char(36) NOT NULL,
  `app_by_id` char(36) NOT NULL,
  `date_app` date DEFAULT NULL,
  `on_hold` char(1) DEFAULT 'N',
  `denied` char(1) DEFAULT 'N',
  `remarks` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `fixed_asset_item_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_trans' => <<<'SQL'
CREATE TABLE `fa_trans` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `date_trans` date DEFAULT NULL,
  `fa_trans_req_id` char(36) DEFAULT NULL,
  `from_department_id` char(36) NOT NULL,
  `from_employee_id` char(36) DEFAULT NULL,
  `to_department_id` char(36) NOT NULL,
  `to_employee_id` char(36) DEFAULT NULL,
  `remarks` text,
  `trans_by_id` char(36) NOT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `fixed_asset_item_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fa_trans_req' => <<<'SQL'
CREATE TABLE `fa_trans_req` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `date_req` date DEFAULT NULL,
  `from_department_id` char(36) NOT NULL,
  `from_employee_id` char(36) DEFAULT NULL,
  `to_department_id` char(36) NOT NULL,
  `to_employee_id` char(36) DEFAULT NULL,
  `remarks` text,
  `req_by_id` char(36) NOT NULL,
  `app_by_id` char(36) NOT NULL,
  `date_app` date DEFAULT NULL,
  `on_hold` char(1) DEFAULT 'N',
  `denied` char(1) DEFAULT 'N',
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `fixed_asset_item_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'facility_d' => <<<'SQL'
CREATE TABLE `facility_d` (
  `id` char(36) NOT NULL,
  `file_name` text,
  `desc_facility_d` text,
  `facility_h_id` char(36) DEFAULT NULL,
  `priority` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'facility_h' => <<<'SQL'
CREATE TABLE `facility_h` (
  `id` char(36) NOT NULL,
  `desc_facility_h` text,
  `priority` int DEFAULT NULL,
  `title_facility_h` char(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'feedback' => <<<'SQL'
CREATE TABLE `feedback` (
  `id` char(36) NOT NULL,
  `sender` char(100) NOT NULL,
  `sender_email` char(100) DEFAULT NULL,
  `message` text NOT NULL,
  `date_posted` date DEFAULT NULL,
  `time_posted` char(5) DEFAULT NULL,
  `post_until` date DEFAULT NULL,
  `marked_read` char(1) DEFAULT 'N',
  `approved` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'flag_reg' => <<<'SQL'
CREATE TABLE `flag_reg` (
  `id` char(36) NOT NULL,
  `code_flag_reg` char(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_bal_sht' => <<<'SQL'
CREATE TABLE `fs_bal_sht` (
  `id` char(36) NOT NULL,
  `date_fs_bal_sht_h` date DEFAULT NULL,
  `gl_account_id` char(36) NOT NULL,
  `sub_from_gl_account_id` char(36) DEFAULT NULL,
  `deb_amt` decimal(10,2) DEFAULT NULL,
  `cred_amt` decimal(10,2) DEFAULT NULL,
  `order_no` int DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_cash_flow_d' => <<<'SQL'
CREATE TABLE `fs_cash_flow_d` (
  `id` char(36) NOT NULL,
  `gl_account_id` char(36) DEFAULT NULL,
  `add_amt_ops` decimal(10,2) DEFAULT NULL,
  `sub_amt_ops` decimal(10,2) DEFAULT NULL,
  `add_amt_inv` decimal(10,2) DEFAULT NULL,
  `sub_amt_inv` decimal(10,2) DEFAULT NULL,
  `add_amt_fin` decimal(10,2) DEFAULT NULL,
  `sub_amt_fin` decimal(10,2) DEFAULT NULL,
  `order_no` int DEFAULT NULL,
  `net_cash_flow_ops` decimal(10,2) DEFAULT NULL,
  `fs_cash_flow_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_cash_flow_h' => <<<'SQL'
CREATE TABLE `fs_cash_flow_h` (
  `id` char(36) NOT NULL,
  `date_fs_cash_flow_h` date DEFAULT NULL,
  `net_inc_period` decimal(10,2) DEFAULT NULL,
  `net_cash_ops` decimal(10,2) DEFAULT NULL,
  `net_cash_inv` decimal(10,2) DEFAULT NULL,
  `net_cash_fin` decimal(10,2) DEFAULT NULL,
  `inc_cash` decimal(10,2) DEFAULT NULL,
  `cash_beg` decimal(10,2) DEFAULT NULL,
  `cash_end` decimal(10,2) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_cust_ledger' => <<<'SQL'
CREATE TABLE `fs_cust_ledger` (
  `id` char(36) NOT NULL,
  `customer_id` char(36) NOT NULL,
  `date_trans` date DEFAULT NULL,
  `journal_h_id` char(36) NOT NULL,
  `deb_amt` decimal(10,2) DEFAULT NULL,
  `cred_amt` decimal(10,2) DEFAULT NULL,
  `acct_bal` decimal(10,2) DEFAULT NULL,
  `remarks` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_gl_ledger' => <<<'SQL'
CREATE TABLE `fs_gl_ledger` (
  `id` char(36) NOT NULL,
  `gl_account_id` char(36) NOT NULL,
  `date_trans` date DEFAULT NULL,
  `journal_h_id` char(36) DEFAULT NULL,
  `deb_amt` decimal(10,2) DEFAULT NULL,
  `cred_amt` decimal(10,2) DEFAULT NULL,
  `acct_bal` decimal(10,2) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_inc_stmnt' => <<<'SQL'
CREATE TABLE `fs_inc_stmnt` (
  `id` char(36) NOT NULL,
  `gl_account_id` char(36) NOT NULL,
  `sub_from_gl_account_id` char(36) DEFAULT NULL,
  `deb_amt` decimal(10,2) DEFAULT NULL,
  `cred_amt` decimal(10,2) DEFAULT NULL,
  `order_no` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_income' => <<<'SQL'
CREATE TABLE `fs_income` (
  `id` char(36) NOT NULL,
  `month_fs` int DEFAULT '1',
  `year_fs` int DEFAULT '2016',
  `net_income` decimal(10,2) DEFAULT '0.00',
  `taxes` decimal(10,2) DEFAULT '0.00'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_ret_earn' => <<<'SQL'
CREATE TABLE `fs_ret_earn` (
  `id` char(36) NOT NULL,
  `year_fs` int DEFAULT '2016',
  `balance_beg` decimal(10,2) DEFAULT '0.00',
  `adj_amt` decimal(10,2) DEFAULT '0.00',
  `balance_beg_adj` decimal(10,2) DEFAULT '0.00',
  `net_income` decimal(10,2) DEFAULT '0.00',
  `dividends` decimal(10,2) DEFAULT '0.00',
  `balance_end` decimal(10,2) DEFAULT '0.00'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'fs_sup_ledger' => <<<'SQL'
CREATE TABLE `fs_sup_ledger` (
  `id` char(36) NOT NULL,
  `supplier_id` char(36) NOT NULL,
  `date_trans` date DEFAULT NULL,
  `journal_h_id` char(36) NOT NULL,
  `deb_amt` decimal(10,2) DEFAULT NULL,
  `cred_amt` decimal(10,2) DEFAULT NULL,
  `acct_bal` decimal(10,2) DEFAULT NULL,
  `remarks` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'gallery' => <<<'SQL'
CREATE TABLE `gallery` (
  `id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `caption` text,
  `post_until` date DEFAULT NULL,
  `priority` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'gallery_photo' => <<<'SQL'
CREATE TABLE `gallery_photo` (
  `id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `gallery_id` char(36) NOT NULL,
  `caption` text,
  `priority` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'grades' => <<<'SQL'
CREATE TABLE `grades` (
  `id` char(36) NOT NULL,
  `schedule_h_id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `course_item_id` char(36) NOT NULL,
  `is_remedial` char(1) DEFAULT 'N',
  `day_no` int DEFAULT '0',
  `rating` decimal(10,2) DEFAULT '0.00',
  `passed` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'grading_table_d' => <<<'SQL'
CREATE TABLE `grading_table_d` (
  `id` char(36) NOT NULL,
  `pts` int DEFAULT NULL,
  `equivalent` int DEFAULT NULL,
  `grading_table_h_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'grading_table_h' => <<<'SQL'
CREATE TABLE `grading_table_h` (
  `id` char(36) NOT NULL,
  `no_of_items` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'home_photo' => <<<'SQL'
CREATE TABLE `home_photo` (
  `id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `caption` text,
  `post_until` date DEFAULT NULL,
  `priority` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'income' => <<<'SQL'
CREATE TABLE `income` (
  `id` char(36) NOT NULL,
  `code_income` char(20) NOT NULL,
  `desc_income` char(100) DEFAULT '',
  `one_time` char(1) DEFAULT 'Y',
  `recurring` char(1) DEFAULT 'N',
  `amount` decimal(10,2) DEFAULT '0.00',
  `taxable` char(1) DEFAULT 'Y',
  `basic` char(1) DEFAULT 'Y',
  `mo13` char(1) DEFAULT 'Y',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'instructor_d' => <<<'SQL'
CREATE TABLE `instructor_d` (
  `id` char(36) NOT NULL,
  `instructor_h_id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `as_of` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'instructor_h' => <<<'SQL'
CREATE TABLE `instructor_h` (
  `id` char(36) NOT NULL,
  `code_instructor` char(20) NOT NULL,
  `fname` char(20) NOT NULL,
  `mname` char(20) DEFAULT NULL,
  `lname` char(20) NOT NULL,
  `login_name` char(20) NOT NULL,
  `login_pass` char(20) NOT NULL,
  `login_type_id` char(36) DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `contact_nos` char(100) DEFAULT NULL,
  `email` char(100) DEFAULT NULL,
  `rank_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'jfield' => <<<'SQL'
CREATE TABLE `jfield` (
  `id` char(36) NOT NULL,
  `field_name` char(50) NOT NULL,
  `label` char(50) DEFAULT '',
  `field_type` char(20) DEFAULT '',
  `input_type` char(20) DEFAULT 'text',
  `jtable_id` char(36) DEFAULT '',
  `fk_jtable` char(50) DEFAULT '',
  `display_col` char(100) DEFAULT '',
  `auto_comp_col` char(100) DEFAULT '',
  `container_div` char(50) DEFAULT '',
  `col_width` int DEFAULT '3',
  `break_before` char(1) DEFAULT 'N',
  `search_by` char(1) DEFAULT 'N',
  `in_browse` char(1) DEFAULT 'Y',
  `readonly` char(1) DEFAULT 'N',
  `order_by_prio` int DEFAULT '0',
  `display_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'jfield_login_type' => <<<'SQL'
CREATE TABLE `jfield_login_type` (
  `id` char(36) NOT NULL,
  `jfield_id` char(36) NOT NULL,
  `login_type_id` char(36) NOT NULL,
  `read_ok` char(1) DEFAULT 'Y',
  `update_ok` char(1) DEFAULT 'N',
  `delete_ok` char(1) DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'jtable' => <<<'SQL'
CREATE TABLE `jtable` (
  `id` char(36) NOT NULL,
  `table_name` char(50) NOT NULL,
  `table_label` char(50) DEFAULT '',
  `crud_form_name` char(50) DEFAULT '',
  `parent_table_name` char(50) DEFAULT '',
  `in_menu` char(1) DEFAULT 'Y',
  `menu_id` char(36) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'jtable_login_type' => <<<'SQL'
CREATE TABLE `jtable_login_type` (
  `id` char(36) NOT NULL,
  `jtable_id` char(36) NOT NULL,
  `login_type_id` char(36) NOT NULL,
  `read_ok` char(1) DEFAULT 'Y',
  `update_ok` char(1) DEFAULT 'N',
  `delete_ok` char(1) DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'jtable_rule' => <<<'SQL'
CREATE TABLE `jtable_rule` (
  `id` char(36) NOT NULL,
  `jtable_id` char(36) NOT NULL,
  `jfield_id` char(36) DEFAULT '',
  `required` char(1) DEFAULT 'N',
  `min_value_num` decimal(10,2) DEFAULT '0.00',
  `max_value_num` decimal(10,2) DEFAULT '0.00',
  `min_value_date` date DEFAULT NULL,
  `max_value_date` date DEFAULT NULL,
  `max_len` int DEFAULT '0',
  `min_len` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'know_level' => <<<'SQL'
CREATE TABLE `know_level` (
  `id` char(36) NOT NULL,
  `from_pts` decimal(10,2) NOT NULL,
  `to_pts` decimal(10,2) NOT NULL,
  `code_know_level` char(10) NOT NULL,
  `desc_know_level` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'leave_type' => <<<'SQL'
CREATE TABLE `leave_type` (
  `id` char(36) NOT NULL,
  `code_leave_type` char(20) NOT NULL,
  `desc_leave_type` char(100) DEFAULT '',
  `credit` decimal(10,2) DEFAULT '0.00',
  `cash_conv` char(1) DEFAULT 'N',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'loan' => <<<'SQL'
CREATE TABLE `loan` (
  `id` char(36) NOT NULL,
  `code_loan` char(20) NOT NULL,
  `desc_loan` char(100) DEFAULT '',
  `amount` decimal(10,2) DEFAULT '0.00',
  `max_amount` decimal(10,2) DEFAULT '0.00',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'm_browse_table_header' => <<<'SQL'
CREATE TABLE `m_browse_table_header` (
  `id` char(36) NOT NULL,
  `field_name` char(50) NOT NULL,
  `table_name` char(50) NOT NULL,
  `label` char(50) DEFAULT '',
  `prio` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'm_child_table' => <<<'SQL'
CREATE TABLE `m_child_table` (
  `id` char(36) NOT NULL,
  `table_name` char(50) NOT NULL,
  `parent_table` char(50) NOT NULL,
  `label` char(50) DEFAULT '',
  `prio` int DEFAULT '1',
  `order_by` char(100) DEFAULT '2',
  `form_file` char(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'm_field' => <<<'SQL'
CREATE TABLE `m_field` (
  `id` char(36) NOT NULL,
  `field_name` char(50) NOT NULL,
  `table_name` char(50) NOT NULL,
  `label` char(50) DEFAULT '',
  `input_type` char(20) DEFAULT 'text',
  `required` char(1) DEFAULT 'N',
  `data_type` char(10) DEFAULT 'text',
  `prio` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'm_foreign_field' => <<<'SQL'
CREATE TABLE `m_foreign_field` (
  `id` char(36) NOT NULL,
  `field_name` char(50) NOT NULL,
  `table_name` char(50) NOT NULL,
  `foreign_table` char(50) NOT NULL,
  `display_field` char(50) NOT NULL,
  `col_expression` char(100) DEFAULT '',
  `label` char(50) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'm_form_search' => <<<'SQL'
CREATE TABLE `m_form_search` (
  `id` char(36) NOT NULL,
  `field_name` char(50) NOT NULL,
  `table_name` char(50) NOT NULL,
  `placeholder` char(50) DEFAULT '',
  `prio` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'm_table' => <<<'SQL'
CREATE TABLE `m_table` (
  `id` char(36) NOT NULL,
  `table_name` char(50) NOT NULL,
  `label` char(50) DEFAULT '',
  `order_by` char(100) DEFAULT '2',
  `order_desc` char(4) DEFAULT '',
  `form_file` char(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'market_expense' => <<<'SQL'
CREATE TABLE `market_expense` (
  `id` char(36) NOT NULL,
  `date_used` date DEFAULT NULL,
  `promo_h_id` char(36) DEFAULT NULL,
  `expense_item_id` char(36) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `details` text,
  `login_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'marketing_item' => <<<'SQL'
CREATE TABLE `marketing_item` (
  `id` char(36) NOT NULL,
  `code_item` char(20) NOT NULL,
  `desc_item` char(100) NOT NULL,
  `qty_on_hand` int DEFAULT '0',
  `unit_cost` decimal(10,2) DEFAULT '0.00',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT '',
  `item_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'marketing_item_stock_card' => <<<'SQL'
CREATE TABLE `marketing_item_stock_card` (
  `id` char(36) NOT NULL,
  `date_update` date DEFAULT NULL,
  `marketing_item_id` char(36) NOT NULL,
  `qty_in` int DEFAULT '0',
  `qty_out` int DEFAULT '0',
  `qty_on_hand` int DEFAULT '0',
  `remarks` text,
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT '',
  `released_by_id` char(36) DEFAULT NULL,
  `released_to_id` char(36) DEFAULT NULL,
  `customer_h_id` char(36) DEFAULT NULL,
  `department_id` char(36) DEFAULT NULL,
  `ref_no` char(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'media' => <<<'SQL'
CREATE TABLE `media` (
  `id` char(36) NOT NULL,
  `company_name` char(100) NOT NULL,
  `st_address` char(200) DEFAULT NULL,
  `contact_nos` char(100) DEFAULT NULL,
  `email` char(100) DEFAULT NULL,
  `website` char(100) DEFAULT NULL,
  `media_type` char(20) DEFAULT 'PRINT',
  `rates` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `contact_person` char(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'membership' => <<<'SQL'
CREATE TABLE `membership` (
  `id` char(36) NOT NULL,
  `from_fee` decimal(10,2) NOT NULL,
  `to_fee` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'membership_d' => <<<'SQL'
CREATE TABLE `membership_d` (
  `id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `discounted_rate` decimal(10,2) NOT NULL,
  `membership_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'membership_h' => <<<'SQL'
CREATE TABLE `membership_h` (
  `id` char(36) NOT NULL,
  `main_text` text,
  `file_name` char(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'menu' => <<<'SQL'
CREATE TABLE `menu` (
  `id` char(36) NOT NULL,
  `prompt` char(50) NOT NULL,
  `icon` char(50) DEFAULT 'fa fa-list',
  `prio` int DEFAULT '99'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'menu_item' => <<<'SQL'
CREATE TABLE `menu_item` (
  `id` char(36) NOT NULL,
  `prompt` char(50) NOT NULL,
  `menu_id` char(36) NOT NULL,
  `file_name` char(100) NOT NULL,
  `prio` int DEFAULT '99'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'mission_photo' => <<<'SQL'
CREATE TABLE `mission_photo` (
  `id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `caption` text,
  `post_until` date DEFAULT NULL,
  `priority` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'mtax_d' => <<<'SQL'
CREATE TABLE `mtax_d` (
  `id` char(36) NOT NULL DEFAULT '',
  `mtax_h_id` char(36) DEFAULT '',
  `range_from` decimal(12,2) DEFAULT '0.00',
  `range_to` decimal(12,2) DEFAULT '0.00',
  `tax_amount` decimal(12,2) DEFAULT '0.00',
  `tax_pct_over` decimal(6,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'mtax_h' => <<<'SQL'
CREATE TABLE `mtax_h` (
  `id` char(36) NOT NULL DEFAULT '',
  `code_mtax_h` char(10) DEFAULT '',
  `desc_mtax_h` char(50) DEFAULT '',
  `exemption` decimal(12,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'news' => <<<'SQL'
CREATE TABLE `news` (
  `id` char(36) NOT NULL,
  `header` char(200) DEFAULT NULL,
  `contents` text NOT NULL,
  `post_by` date DEFAULT NULL,
  `post_until` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'news_comment' => <<<'SQL'
CREATE TABLE `news_comment` (
  `id` char(36) NOT NULL,
  `email_address` char(100) NOT NULL,
  `comments` text NOT NULL,
  `news_id` char(36) NOT NULL,
  `posted` date DEFAULT NULL,
  `approved` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'news_photo' => <<<'SQL'
CREATE TABLE `news_photo` (
  `id` char(36) NOT NULL,
  `news_id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `caption` text,
  `post_until` date DEFAULT NULL,
  `priority` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'objective' => <<<'SQL'
CREATE TABLE `objective` (
  `id` char(36) NOT NULL,
  `description` char(100) NOT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'old_course' => <<<'SQL'
CREATE TABLE `old_course` (
  `CourseID` int NOT NULL,
  `ParentCourseID` int NOT NULL,
  `CourseCategoryID` int NOT NULL,
  `LogTypeID` int NOT NULL,
  `Acronym` varchar(20) NOT NULL,
  `Title` varchar(250) NOT NULL,
  `Description` varchar(500) NOT NULL,
  `Duration` int NOT NULL,
  `Cost` int NOT NULL,
  `CertificateCourseTitle` varchar(500) NOT NULL,
  `CertificateBody` longtext NOT NULL,
  `CertificateBodyFont` int NOT NULL,
  `DateAdded` int NOT NULL,
  `DateLastModified` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'old_schedule' => <<<'SQL'
CREATE TABLE `old_schedule` (
  `CourseBatchID` int NOT NULL,
  `CourseID` int NOT NULL,
  `BatchCode` int NOT NULL,
  `Amount` varchar(20) NOT NULL,
  `RoomID` int NOT NULL,
  `ScheduleDate` varchar(500) NOT NULL,
  `ScheduleFirstDate` int NOT NULL,
  `ScheduleLastDate` int NOT NULL,
  `StartTime` varchar(5) NOT NULL,
  `EndTime` varchar(5) NOT NULL,
  `TimeSchedule` varchar(10) NOT NULL,
  `InstructorUserID` int NOT NULL,
  `AssessorUserID` int NOT NULL,
  `TrainingManagerID` int NOT NULL,
  `ReleasingAssistantID` int NOT NULL,
  `RegistrationSupervisorID` int NOT NULL,
  `HRManagerID` int NOT NULL,
  `PresidentID` int NOT NULL,
  `PrintStatus` int NOT NULL,
  `DateAdded` int NOT NULL,
  `DateLastModified` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'old_student' => <<<'SQL'
CREATE TABLE `old_student` (
  `StudentID` int NOT NULL,
  `StudentNumber` int NOT NULL,
  `RankID` int NOT NULL,
  `SeamansBookNumber` varchar(30) NOT NULL,
  `FirstName` varchar(100) NOT NULL,
  `MiddleName` varchar(100) NOT NULL,
  `MiddleInitial` varchar(50) NOT NULL,
  `LastName` varchar(100) NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `Birthdate` date NOT NULL,
  `Address` varchar(500) NOT NULL,
  `CityID` int NOT NULL,
  `TelephoneNumber` varchar(20) NOT NULL,
  `CellphoneNumber` varchar(20) NOT NULL,
  `EmailAddress` varchar(255) NOT NULL,
  `CompanyID` int NOT NULL,
  `CompanyName` varchar(255) NOT NULL,
  `EndorsedID` int NOT NULL,
  `DateModified` int NOT NULL,
  `LogTypeID` int NOT NULL,
  `UserID` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'old_student_course' => <<<'SQL'
CREATE TABLE `old_student_course` (
  `StudentCourseID` int NOT NULL,
  `OrigStudentCourseID` int NOT NULL,
  `StudentID` int NOT NULL,
  `StudentNumber` int NOT NULL,
  `CourseID` int NOT NULL,
  `CertificateNumber` int NOT NULL,
  `SecurityNumber` int NOT NULL,
  `Quizzes` varchar(255) NOT NULL,
  `FinalAssessment` int NOT NULL,
  `CourseBatchID` int NOT NULL,
  `OrigCourseBatchID` int NOT NULL,
  `StudentStatusID` int NOT NULL,
  `TypeOfPaymentID` int NOT NULL,
  `CompanyID` int NOT NULL,
  `EndorsedID` int NOT NULL,
  `Payment` varchar(20) NOT NULL,
  `Balance` varchar(20) NOT NULL,
  `Discount` varchar(20) NOT NULL,
  `UserID` int NOT NULL,
  `Result` varchar(20) NOT NULL,
  `CertReleaseDate` varchar(11) DEFAULT NULL,
  `DateOfEnrollment` int NOT NULL,
  `DateModified` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'organization' => <<<'SQL'
CREATE TABLE `organization` (
  `id` char(36) NOT NULL,
  `full_name` char(100) NOT NULL,
  `position` char(100) NOT NULL,
  `file_name` text,
  `priority` int DEFAULT NULL,
  `contact_nos` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'overtime' => <<<'SQL'
CREATE TABLE `overtime` (
  `id` char(36) NOT NULL,
  `desc_overtime` char(50) NOT NULL,
  `multiplier` decimal(10,2) DEFAULT '1.00',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'package_d' => <<<'SQL'
CREATE TABLE `package_d` (
  `id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `course_fee_p` decimal(10,2) DEFAULT NULL,
  `package_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'package_h' => <<<'SQL'
CREATE TABLE `package_h` (
  `id` char(36) NOT NULL,
  `ref_no` char(10) NOT NULL,
  `customer_h_id` char(36) DEFAULT NULL,
  `desc_package_h` text,
  `package_amount` decimal(10,2) DEFAULT '0.00',
  `active` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'page' => <<<'SQL'
CREATE TABLE `page` (
  `id` char(36) NOT NULL,
  `file_name` char(100) NOT NULL,
  `file_desc` char(100) NOT NULL,
  `admin_only` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'page_access' => <<<'SQL'
CREATE TABLE `page_access` (
  `id` char(36) NOT NULL,
  `page_id` char(36) NOT NULL,
  `login_type_id` char(36) NOT NULL,
  `read_ok` char(1) DEFAULT 'N',
  `update_ok` char(1) DEFAULT 'N',
  `delete_ok` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'page_contents' => <<<'SQL'
CREATE TABLE `page_contents` (
  `id` char(36) NOT NULL,
  `home` text,
  `about` text,
  `profile_page` text,
  `mission` text,
  `contact` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'pagibig' => <<<'SQL'
CREATE TABLE `pagibig` (
  `id` char(36) NOT NULL DEFAULT '',
  `range_from` decimal(12,2) DEFAULT '0.00',
  `range_to` decimal(12,2) DEFAULT '0.00',
  `er_shared` decimal(12,2) DEFAULT '0.00',
  `er_share_type` int DEFAULT '0',
  `ee_share` decimal(12,2) DEFAULT '0.00',
  `ee_share_type` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'partner' => <<<'SQL'
CREATE TABLE `partner` (
  `id` char(36) NOT NULL,
  `company` char(100) NOT NULL,
  `address` text,
  `logo_file` text,
  `website` char(100) DEFAULT NULL,
  `priority` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'pay_group' => <<<'SQL'
CREATE TABLE `pay_group` (
  `id` char(36) NOT NULL,
  `code_pay_group` char(20) NOT NULL,
  `desc_pay_group` char(100) DEFAULT '',
  `monthly` char(1) DEFAULT 'N',
  `semi_monthly` char(1) DEFAULT 'Y',
  `weekly` char(1) DEFAULT 'N',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'pay_mode' => <<<'SQL'
CREATE TABLE `pay_mode` (
  `id` char(36) NOT NULL,
  `code_pay_mode` char(20) NOT NULL,
  `desc_pay_mode` char(100) DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `active` char(1) DEFAULT 'Y'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'payroll' => <<<'SQL'
CREATE TABLE `payroll` (
  `id` char(36) NOT NULL,
  `payroll_date` date DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `pay_group_id` char(36) DEFAULT '',
  `login_id` char(36) DEFAULT '',
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'petty_cash' => <<<'SQL'
CREATE TABLE `petty_cash` (
  `id` char(36) NOT NULL,
  `date_released` date DEFAULT NULL,
  `released_to_id` char(36) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `released_by_id` char(36) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `status` char(1) DEFAULT NULL,
  `details` text,
  `customer_h_id` char(36) DEFAULT NULL,
  `type` char(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'petty_cash_customer_h' => <<<'SQL'
CREATE TABLE `petty_cash_customer_h` (
  `id` char(36) NOT NULL,
  `petty_cash_id` char(36) DEFAULT NULL,
  `customer_h_id` char(36) DEFAULT NULL,
  `petty_cash_amount` decimal(10,2) DEFAULT NULL,
  `remarks` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'philhealth' => <<<'SQL'
CREATE TABLE `philhealth` (
  `id` char(36) NOT NULL DEFAULT '',
  `range_from` decimal(12,2) DEFAULT '0.00',
  `range_to` decimal(12,2) DEFAULT '0.00',
  `er_share` decimal(12,2) DEFAULT '0.00',
  `ee_share` decimal(12,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'ppe_issuance' => <<<'SQL'
CREATE TABLE `ppe_issuance` (
  `id` char(36) NOT NULL,
  `schedule_h_id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `date_iss` date DEFAULT NULL,
  `student_id` char(36) NOT NULL,
  `helmet` char(20) DEFAULT NULL,
  `vest` char(20) DEFAULT NULL,
  `locker` char(20) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'principal' => <<<'SQL'
CREATE TABLE `principal` (
  `id` char(36) NOT NULL,
  `code_principal` char(20) NOT NULL,
  `company` char(100) NOT NULL,
  `representative` text,
  `contact_nos` text,
  `nationality` char(50) DEFAULT NULL,
  `head_office` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'profile_photo' => <<<'SQL'
CREATE TABLE `profile_photo` (
  `id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `caption` text,
  `post_until` date DEFAULT NULL,
  `priority` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'promo_d' => <<<'SQL'
CREATE TABLE `promo_d` (
  `id` char(36) NOT NULL,
  `promo_h_id` char(36) DEFAULT NULL,
  `course_h_id` char(36) DEFAULT NULL,
  `course_category_id` char(36) DEFAULT NULL,
  `std_discount_d` decimal(10,2) DEFAULT NULL,
  `notes` text,
  `admin_fee` decimal(10,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'promo_expense' => <<<'SQL'
CREATE TABLE `promo_expense` (
  `id` char(36) NOT NULL,
  `promo_h_id` char(36) DEFAULT NULL,
  `trans_date` date DEFAULT NULL,
  `particulars` text,
  `amount` decimal(10,2) DEFAULT NULL,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'promo_h' => <<<'SQL'
CREATE TABLE `promo_h` (
  `id` char(36) NOT NULL,
  `code_promo_h` char(20) NOT NULL,
  `desc_promo_h` char(100) DEFAULT NULL,
  `effective_from` date DEFAULT NULL,
  `effective_to` date DEFAULT NULL,
  `std_discount` decimal(10,2) DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `approved` date DEFAULT NULL,
  `apply_to_all` char(1) DEFAULT 'N',
  `file_name` text,
  `login_id` char(36) DEFAULT NULL,
  `apply_to_cat` char(1) DEFAULT 'N',
  `promo_for` char(1) DEFAULT NULL,
  `approved_date` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'promo_h_photo' => <<<'SQL'
CREATE TABLE `promo_h_photo` (
  `id` char(36) NOT NULL,
  `promo_h_id` char(36) NOT NULL,
  `file_name` text NOT NULL,
  `priority` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'province' => <<<'SQL'
CREATE TABLE `province` (
  `id` char(36) NOT NULL,
  `name_province` char(50) NOT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'rank' => <<<'SQL'
CREATE TABLE `rank` (
  `id` char(36) NOT NULL,
  `code_rank` char(20) NOT NULL,
  `desc_rank` char(100) DEFAULT NULL,
  `rank_type` char(20) DEFAULT 'Ratings',
  `dept` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'registration_d' => <<<'SQL'
CREATE TABLE `registration_d` (
  `id` char(36) NOT NULL,
  `registration_h_id` char(36) NOT NULL,
  `schedule_h_id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `promo_h_id` char(36) DEFAULT NULL,
  `course_fee_d` decimal(10,2) DEFAULT NULL,
  `amount_due_d` decimal(10,2) DEFAULT NULL,
  `amount_discount_d` decimal(10,2) DEFAULT NULL,
  `arr_discount` decimal(10,2) DEFAULT NULL,
  `amount_paid_d` decimal(10,2) DEFAULT NULL,
  `remedial` char(1) DEFAULT 'N',
  `void` char(1) DEFAULT 'N',
  `rem_day_no` int DEFAULT NULL,
  `enr_no` int DEFAULT NULL,
  `cert_no` char(50) DEFAULT NULL,
  `sec_no` char(50) DEFAULT NULL,
  `date_void` date DEFAULT NULL,
  `cert_rel` date DEFAULT NULL,
  `date_issued` date DEFAULT NULL,
  `fully_paid` char(1) DEFAULT 'N',
  `package_h_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'registration_h' => <<<'SQL'
CREATE TABLE `registration_h` (
  `id` char(36) NOT NULL,
  `trans_date` date DEFAULT NULL,
  `student_id` char(36) NOT NULL,
  `customer_h_id` char(36) DEFAULT NULL,
  `customer_d_id` char(36) DEFAULT NULL,
  `referred_by` char(36) DEFAULT NULL,
  `or_no` char(20) DEFAULT NULL,
  `or_date` date DEFAULT NULL,
  `amount_due` decimal(10,2) DEFAULT NULL,
  `amount_discount` decimal(10,2) DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `bank_id` char(36) DEFAULT NULL,
  `bank_acct_name` text,
  `bank_acct_num` text,
  `check_no` char(50) DEFAULT NULL,
  `check_date` date DEFAULT NULL,
  `personal` char(1) DEFAULT 'N',
  `soa_no` char(20) DEFAULT NULL,
  `soa_date` date DEFAULT NULL,
  `pay_mode_id` char(36) DEFAULT NULL,
  `salesman_id` char(36) DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `bal_charge` char(1) DEFAULT 'N',
  `rank_id` char(36) DEFAULT NULL,
  `sphere` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'reimbursement' => <<<'SQL'
CREATE TABLE `reimbursement` (
  `id` char(36) NOT NULL,
  `date_reimbursed` date DEFAULT NULL,
  `salesman_id` char(36) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `customer_h_id` char(36) DEFAULT NULL,
  `desc_activity` text,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `petty_cash_id` char(36) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'remedial' => <<<'SQL'
CREATE TABLE `remedial` (
  `id` char(36) NOT NULL,
  `date_reg` date DEFAULT NULL,
  `student_id` char(36) NOT NULL,
  `schedule_h_id` char(36) NOT NULL,
  `date_rem` date DEFAULT NULL,
  `day_no` int DEFAULT NULL,
  `instructor_h_id` char(36) DEFAULT NULL,
  `grade` decimal(10,2) DEFAULT NULL,
  `passed` char(1) DEFAULT 'N',
  `orig_schedule_h_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'report_d' => <<<'SQL'
CREATE TABLE `report_d` (
  `id` char(36) NOT NULL,
  `field_name` char(20) NOT NULL,
  `loc_x` decimal(10,2) DEFAULT '10.00',
  `loc_y` decimal(10,2) DEFAULT '10.00',
  `cell_width` decimal(10,2) DEFAULT '100.00',
  `font_size` int DEFAULT '10',
  `font_height` int DEFAULT '5',
  `font_name` char(20) DEFAULT 'Arial',
  `r_fill` int DEFAULT '255',
  `g_fill` int DEFAULT '255',
  `b_fill` int DEFAULT '255',
  `w_border` char(1) DEFAULT 'N',
  `is_label` char(1) DEFAULT 'Y',
  `in_detail` char(1) DEFAULT 'N',
  `report_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'report_h' => <<<'SQL'
CREATE TABLE `report_h` (
  `id` char(36) NOT NULL,
  `rep_title` char(100) NOT NULL,
  `rep_table` char(50) NOT NULL,
  `paper` char(10) DEFAULT 'A4',
  `font_size` int DEFAULT '10',
  `font_height` int DEFAULT '5',
  `font_name` char(20) DEFAULT 'Arial',
  `r_fill` int DEFAULT '255',
  `g_fill` int DEFAULT '255',
  `b_fill` int DEFAULT '255'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'report_image' => <<<'SQL'
CREATE TABLE `report_image` (
  `id` char(36) NOT NULL,
  `filename` char(100) NOT NULL,
  `loc_x` decimal(10,2) DEFAULT '10.00',
  `loc_y` decimal(10,2) DEFAULT '10.00',
  `img_width` decimal(10,2) DEFAULT '100.00',
  `report_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'report_xls_d' => <<<'SQL'
CREATE TABLE `report_xls_d` (
  `id` char(36) NOT NULL,
  `field_label` char(50) DEFAULT NULL,
  `field_name` char(50) DEFAULT NULL,
  `cell_addr` char(5) DEFAULT NULL,
  `col_num` char(5) DEFAULT NULL,
  `row_num` int DEFAULT NULL,
  `repeating` char(1) DEFAULT 'Y',
  `report_xls_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'report_xls_h' => <<<'SQL'
CREATE TABLE `report_xls_h` (
  `id` char(36) NOT NULL,
  `report_code` char(10) NOT NULL,
  `report_title` char(100) NOT NULL,
  `report_file` char(100) DEFAULT NULL,
  `query_file` char(100) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'reservation' => <<<'SQL'
CREATE TABLE `reservation` (
  `id` char(36) NOT NULL,
  `full_name` char(100) NOT NULL,
  `email` char(100) DEFAULT NULL,
  `contact_nos` char(100) DEFAULT NULL,
  `date_res` date DEFAULT NULL,
  `time_res` char(5) DEFAULT NULL,
  `schedule_h_id` char(36) DEFAULT NULL,
  `course_h_id` char(36) DEFAULT NULL,
  `marked` char(1) DEFAULT 'N',
  `customer_h_id` char(36) DEFAULT NULL,
  `slots` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'rev_fund_d' => <<<'SQL'
CREATE TABLE `rev_fund_d` (
  `id` char(36) NOT NULL,
  `rev_fund_d_date` date DEFAULT NULL,
  `salesman_id` char(36) DEFAULT NULL,
  `employee_id` char(36) DEFAULT NULL,
  `particular` text,
  `rev_fund_d_amt` decimal(10,2) DEFAULT NULL,
  `rev_fund_h_id` char(36) DEFAULT NULL,
  `petty_cash_id` char(36) DEFAULT NULL,
  `type` char(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'rev_fund_h' => <<<'SQL'
CREATE TABLE `rev_fund_h` (
  `id` char(36) NOT NULL,
  `department_id` char(36) DEFAULT NULL,
  `rev_fund_h_date` date DEFAULT NULL,
  `fund` decimal(10,2) DEFAULT NULL,
  `cv_no` char(50) DEFAULT NULL,
  `cv_amount` decimal(10,2) DEFAULT NULL,
  `cv_date` date DEFAULT NULL,
  `prepared_by_id` char(36) DEFAULT NULL,
  `noted_by_id` char(36) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'room_d' => <<<'SQL'
CREATE TABLE `room_d` (
  `id` char(36) NOT NULL,
  `equipment_id` char(36) NOT NULL,
  `room_h_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'room_h' => <<<'SQL'
CREATE TABLE `room_h` (
  `id` char(36) NOT NULL,
  `code_room_h` char(20) NOT NULL,
  `max_capacity` int DEFAULT NULL,
  `opt_capacity` int DEFAULT NULL,
  `remarks` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'sales_activity' => <<<'SQL'
CREATE TABLE `sales_activity` (
  `id` char(36) NOT NULL,
  `code_sales_activity` char(20) NOT NULL,
  `desc_sales_activity` char(100) DEFAULT NULL,
  `step_no` int DEFAULT NULL,
  `max_budget` decimal(10,2) DEFAULT NULL,
  `std_budget` decimal(10,2) DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'sales_budget_d' => <<<'SQL'
CREATE TABLE `sales_budget_d` (
  `id` char(36) NOT NULL,
  `salesman_id` char(36) DEFAULT NULL,
  `gl_account_id` char(36) DEFAULT NULL,
  `amount_budget_d` decimal(10,2) DEFAULT NULL,
  `sales_budget_h_id` char(36) DEFAULT NULL,
  `year_budget_d` int DEFAULT NULL,
  `month_budget_d` int DEFAULT NULL,
  `budget_item_id` char(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'sales_budget_h' => <<<'SQL'
CREATE TABLE `sales_budget_h` (
  `id` char(36) NOT NULL,
  `year_budget` int DEFAULT NULL,
  `month_budget` int DEFAULT NULL,
  `gl_account_id` char(36) DEFAULT NULL,
  `amount_budget` decimal(10,2) DEFAULT NULL,
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `budget_item_id` char(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL,
            'sales_target_d' => <<<'SQL'
CREATE TABLE `sales_target_d` (
  `id` char(36) NOT NULL,
  `sales_target_h_id` char(36) DEFAULT NULL,
  `course_h_id` char(36) DEFAULT NULL,
  `target_amount` decimal(10,2) NOT NULL,
  `target_enrollees_d` int DEFAULT NULL,
  `salesman_id` char(36) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'sales_target_h' => <<<'SQL'
CREATE TABLE `sales_target_h` (
  `id` char(36) NOT NULL,
  `trans_date` date DEFAULT NULL,
  `total_sales_target` decimal(10,2) DEFAULT NULL,
  `target_enrollees` int DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'salesman' => <<<'SQL'
CREATE TABLE `salesman` (
  `id` char(36) NOT NULL,
  `code_salesman` char(20) NOT NULL,
  `fname` char(20) NOT NULL,
  `mname` char(20) DEFAULT NULL,
  `lname` char(20) NOT NULL,
  `contact_nos` text NOT NULL,
  `address` text NOT NULL,
  `login_name` char(20) NOT NULL,
  `login_pass` char(20) NOT NULL,
  `is_admin` char(1) DEFAULT 'N',
  `login_type_id` char(36) NOT NULL,
  `remarks` text,
  `active` char(1) DEFAULT 'Y',
  `login_id` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `employee_id` char(36) DEFAULT NULL,
  `position_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'salesman_activity' => <<<'SQL'
CREATE TABLE `salesman_activity` (
  `id` char(36) NOT NULL,
  `salesman_id` char(36) NOT NULL,
  `sales_activity_id` char(36) NOT NULL,
  `date_planned` date DEFAULT NULL,
  `date_done` date DEFAULT NULL,
  `customer_h_id` char(36) DEFAULT NULL,
  `customer_d_id` char(36) DEFAULT NULL,
  `amt_budgeted` decimal(10,2) DEFAULT NULL,
  `amt_expended` decimal(10,2) DEFAULT NULL,
  `photo_file` text,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `remarks_plan` text
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'salesman_expense_item' => <<<'SQL'
CREATE TABLE `salesman_expense_item` (
  `id` char(36) NOT NULL,
  `salesman_id` char(36) NOT NULL,
  `date_spent` date DEFAULT NULL,
  `expense_item_id` char(36) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `charge_to_id` char(36) DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'salesman_voucher' => <<<'SQL'
CREATE TABLE `salesman_voucher` (
  `id` char(36) NOT NULL,
  `salesman_id` char(36) NOT NULL,
  `date_given` date DEFAULT NULL,
  `voucher_no` char(20) DEFAULT NULL,
  `voucher_date` date DEFAULT NULL,
  `disbursed` decimal(10,2) NOT NULL,
  `liquidated` decimal(10,2) DEFAULT NULL,
  `allowance` char(1) DEFAULT 'N',
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'schedule_d' => <<<'SQL'
CREATE TABLE `schedule_d` (
  `id` char(36) NOT NULL,
  `schedule_h_id` char(36) DEFAULT NULL,
  `instructor_h_d_id` char(36) DEFAULT NULL,
  `room_h_d_id` char(36) DEFAULT NULL,
  `sched_date` date DEFAULT NULL,
  `from_d_time` char(5) NOT NULL,
  `to_d_time` char(5) NOT NULL,
  `day_no` int DEFAULT NULL,
  `course_item_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'schedule_h' => <<<'SQL'
CREATE TABLE `schedule_h` (
  `id` char(36) NOT NULL,
  `code_schedule_h` char(30) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `instructor_h_id` char(36) DEFAULT NULL,
  `assessor_id` char(36) DEFAULT NULL,
  `room_h_id` char(36) DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `from_time` char(5) NOT NULL,
  `to_time` char(5) NOT NULL,
  `train_manager_id` char(36) DEFAULT NULL,
  `releas_asst_id` char(36) DEFAULT NULL,
  `reg_super_id` char(36) DEFAULT NULL,
  `hr_manager_id` char(36) DEFAULT NULL,
  `president_id` char(36) DEFAULT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `instructor2_h_id` char(36) DEFAULT NULL,
  `assessor2_id` char(36) DEFAULT NULL,
  `practicum` char(50) DEFAULT NULL,
  `room2_h_id` char(36) DEFAULT NULL,
  `practicum_date` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'signatory' => <<<'SQL'
CREATE TABLE `signatory` (
  `id` char(36) NOT NULL,
  `fname` char(20) NOT NULL,
  `mname` char(20) DEFAULT NULL,
  `lname` char(20) NOT NULL,
  `title` char(100) NOT NULL,
  `remarks` text,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'sss' => <<<'SQL'
CREATE TABLE `sss` (
  `id` char(36) NOT NULL DEFAULT '',
  `range_from` decimal(15,2) DEFAULT '0.00',
  `range_to` decimal(15,2) DEFAULT '0.00',
  `er_share` decimal(15,2) DEFAULT '0.00',
  `ee_share` decimal(15,2) DEFAULT '0.00',
  `ecc` decimal(15,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'stax_d' => <<<'SQL'
CREATE TABLE `stax_d` (
  `id` char(36) NOT NULL DEFAULT '',
  `stax_h_id` char(36) DEFAULT '',
  `range_from` decimal(12,2) DEFAULT '0.00',
  `range_to` decimal(12,2) DEFAULT '0.00',
  `tax_amount` decimal(12,2) DEFAULT '0.00',
  `tax_pct_over` decimal(6,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'stax_h' => <<<'SQL'
CREATE TABLE `stax_h` (
  `id` char(36) NOT NULL DEFAULT '',
  `code_stax_h` char(10) DEFAULT '',
  `desc_stax_h` char(50) DEFAULT '',
  `exemption` decimal(12,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL,
            'student' => <<<'SQL'
CREATE TABLE `student` (
  `id` char(36) NOT NULL,
  `student_no` char(25) NOT NULL,
  `seaman_book` char(50) DEFAULT NULL,
  `fname` char(50) NOT NULL,
  `mname` char(50) DEFAULT NULL,
  `lname` char(50) NOT NULL,
  `sex` char(2) DEFAULT 'M',
  `bdate` date DEFAULT NULL,
  `address` text,
  `contact_nos` text,
  `email` text,
  `photo_file` text,
  `walk_in` char(1) DEFAULT 'N',
  `rank_id` char(36) DEFAULT NULL,
  `remarks` text,
  `member_since` date DEFAULT NULL,
  `pts_earned` int DEFAULT NULL,
  `updated_by` char(36) DEFAULT NULL,
  `last_update` char(20) DEFAULT '',
  `mi` char(5) DEFAULT NULL,
  `customer_h_id` char(36) DEFAULT NULL,
  `status` char(10) DEFAULT NULL,
  `religion` char(100) DEFAULT NULL,
  `sss` char(15) DEFAULT NULL,
  `tin_no` char(15) DEFAULT NULL,
  `college` text,
  `high_school` text,
  `elementary` text,
  `bplace` char(100) DEFAULT NULL,
  `valid_ids` text,
  `beneficiary` char(100) DEFAULT NULL,
  `relationship` char(50) DEFAULT NULL,
  `srn` char(50) DEFAULT NULL,
  `city_id` char(36) DEFAULT '',
  `province_id` char(36) DEFAULT '',
  `country_id` char(36) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'student_course_d' => <<<'SQL'
CREATE TABLE `student_course_d` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `course_d_id` char(36) NOT NULL,
  `rating` decimal(10,2) DEFAULT NULL,
  `passed` char(1) DEFAULT NULL,
  `schedule_h_id` char(36) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
            'student_course_h' => <<<'SQL'
CREATE TABLE `student_course_h` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `course_h_id` char(36) NOT NULL,
  `registration_h_id` char(36) DEFAULT NULL,
  `registration_d_id` char(36) DEFAULT NULL,
  `schedule_h_id` char(36) DEFAULT NULL,
  `remedial_id` char(36) DEFAULT NULL,
  `rem_schedule_h_id` char(36) DEFAULT NULL,
  `rating` decimal(10,2) DEFAULT NULL,
  `cert_no` char(20) DEFAULT NULL,
  `sec_no` char(20) DEFAULT NULL,
  `grade_remarks` char(20) DEFAULT NULL,
  `void` char(1) DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL,
        ];
    }
};
