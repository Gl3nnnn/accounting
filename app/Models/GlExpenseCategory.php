<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GlExpenseCategory extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'gl_expense_cat';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'desc_gl_expense_cat',
        'parent_gl_account_id',
    ];

    public function parentAccount()
    {
        return $this->belongsTo(GlAccount::class, 'parent_gl_account_id', 'id');
    }

    public function glAccount()
    {
        return $this->belongsTo(GlAccount::class, 'gl_expense_cat_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }
}