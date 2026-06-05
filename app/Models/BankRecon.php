<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankRecon extends Model
{
    protected $table = 'bank_recon';

    protected $fillable = [
        'date_stmnt',
        'bank_account_id',
        'date_begin',
        'balance_beg',
        'balance_end',
        'service_charge',
        'service_gl_account_id',
        'interest_earned',
        'interest_gl_account_id',
        'login_id',
        'last_update',
    ];
}

