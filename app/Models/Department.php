<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'department';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code_department',
        'name_department',
        'login_id',
        'last_update',
    ];

    public function purchaseRequisitions()
    {
        return $this->hasMany(PurchaseRequisition::class, 'department_id', 'id');
    }
}