<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalD extends Model
{
    protected $table = 'journal_d';

    protected $fillable = [
        'journal_h_id',
        'deb_gl_account_id',
        'deb_amount',
        'cred_gl_account_id',
        'cred_amount',
    ];
}

