<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CostCenter extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'cost_center';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code_cost_center',
        'name_cost_center',
        'active',
        'login_id',
        'last_update',
    ];

    protected $hidden = [
        'login_id',
    ];
}