<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlAccount extends Model
{
    protected $table = 'gl_account';

    protected $fillable = [
        'code_gl_account',
        'title_gl_account',
        'gl_account_type',
        'parent_gl_account_id',
        'dep_gl_account_id',
        'contra_gl_account_id',
        'notes',
        'currency',
        'login_id',
    ];
}

