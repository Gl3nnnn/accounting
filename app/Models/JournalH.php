<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalH extends Model
{
    protected $table = 'journal_h';

    protected $fillable = [
        'jv_no',
        'trans_date',
        'remarks',
        'login_id',
        'last_update',
    ];
}

