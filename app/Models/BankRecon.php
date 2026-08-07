<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class BankRecon extends Model
{
    use HasUuid;

    protected $table = 'bank_recon';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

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

