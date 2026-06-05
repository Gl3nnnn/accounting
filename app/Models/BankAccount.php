<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $table = 'bank_account';

    protected $fillable = [
        'bank_acct_no',
        'bank_acct_name',
        'gl_account_id',
        'name_bank',
        'bank_address',
        'login_id',
        'last_update',
    ];
}

