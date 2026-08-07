<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert departments (legacy schema - only basic columns)
        DB::table('department')->insertOrIgnore([
            'id' => 'e4b42750-dc7e-11e2-9fe7-3860778b3b67',
            'code_department' => 'FIN/ACCTNG',
            'name_department' => 'Accounting & Finance',
        ]);

        // Insert employees (legacy schema)
        DB::table('employee')->insertOrIgnore([
            'id' => 'e959dd11-ca5d-11eb-9b49-484d7eeed72b',
            'emp_no' => '2017-I-051',
            'fname' => 'Raymark',
            'mname' => 'M',
            'lname' => 'Ferrer',
            'position_id' => 'daea54df-ce51-11eb-b9fb-484d7eeed72b',
            'department_id' => 'e4b42750-dc7e-11e2-9fe7-3860778b3b67',
            'contact_nos' => 'to follow',
            'st_address' => 'Iloilo',
            'city_id' => null,
            'province_id' => null,
            'bdate' => null,
            'civil_status' => null,
            'date_hired' => null,
            'sss_no' => null,
            'tin_no' => null,
            'philhealth_no' => null,
            'pagibig_no' => null,
            'dependents' => null,
            'tax_type' => null,
            'sex' => null,
            'reg_rate' => null,
            'father_name' => null,
            'mother_name' => null,
            'spouse_name' => null,
            'login_id' => 'abc21314-7bc5-11eb-9693-484d7eeed72b',
            'last_update' => '2021-09-21 08:48:26',
            'active' => 'N',
            'pay_group_id' => '',
        ]);
    }
}