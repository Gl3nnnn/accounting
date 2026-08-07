<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GlAccount extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'gl_account';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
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

    protected $hidden = [
        'login_id',
    ];
}
