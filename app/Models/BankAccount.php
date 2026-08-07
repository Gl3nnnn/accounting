<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasUuid;

    protected $table = 'bank_account';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'bank_acct_no',
        'bank_acct_name',
        'gl_account_id',
        'name_bank',
        'bank_address',
        'login_id',
        'last_update',
    ];
}
