<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpenseItem extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'expense_item';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code_expense_item',
        'desc_expense_item',
        'max_budget',
        'std_budget',
        'active',
        'login_id',
        'last_update',
    ];
}