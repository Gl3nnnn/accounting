<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LegacyAuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample Login Types
        DB::table('login_type')->insert([
            [
                'id' => '39df3f98-27d7-11e1-b035-60eb6957ff4c',
                'code_login_type' => 'ACCTNG',
                'desc_login_type' => 'Accounting Dept',
                'is_admin' => 'Y',
                'accounting' => 'Y',
                'access_level' => 3
            ],
            [
                'id' => '39df42cc-27d7-11e1-b035-60eb6957ff4c',
                'code_login_type' => 'REGASST',
                'desc_login_type' => 'Registration Assistant',
                'is_admin' => 'N',
                'accounting' => 'N',
                'access_level' => 3
            ],
            [
                'id' => '39efec58-27d7-11e1-b035-60eb6957ff4c',
                'code_login_type' => 'ITADMIN',
                'desc_login_type' => 'I.T. Administrator',
                'is_admin' => 'Y',
                'accounting' => 'Y',
                'access_level' => 3
            ],
        ]);

        // Sample Users (Legacy plain-text passwords)
        DB::table('login')->insert([
            [
                'id' => '39f00044-27d7-11e1-b035-60eb6957ff4c',
                'login_name' => 'jetus',
                'login_pass' => 'patola123',
                'password' => null, // Not yet upgraded
                'is_admin' => 'Y',
                'login_type_id' => '39df3f98-27d7-11e1-b035-60eb6957ff4c',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '86534735-6fff-11eb-b2f5-3860778b3b67',
                'login_name' => 'Paul',
                'login_pass' => '1234',
                'password' => null, // Not yet upgraded
                'is_admin' => 'Y',
                'login_type_id' => '39efec58-27d7-11e1-b035-60eb6957ff4c',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '87632b6e-cf88-11e9-b055-3860778b3b67',
                'login_name' => 'april',
                'login_pass' => 'April123',
                'password' => null, // Not yet upgraded
                'is_admin' => 'N',
                'login_type_id' => '39df42cc-27d7-11e1-b035-60eb6957ff4c',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
