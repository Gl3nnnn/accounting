<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'employee';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'emp_no',
        'fname',
        'mname',
        'lname',
        'position_id',
        'department_id',
        'contact_nos',
        'st_address',
        'city_id',
        'province_id',
        'bdate',
        'civil_status',
        'date_hired',
        'sss_no',
        'tin_no',
        'philhealth_no',
        'pagibig_no',
        'dependents',
        'tax_type',
        'sex',
        'reg_rate',
        'father_name',
        'mother_name',
        'spouse_name',
        'login_id',
        'last_update',
        'active',
        'pay_group_id',
    ];

    protected function casts(): array
    {
        return [
            'bdate' => 'date',
            'date_hired' => 'date',
            'reg_rate' => 'decimal:2',
        ];
    }

    public function getEmpNameAttribute()
    {
        return trim("{$this->fname} {$this->mname} {$this->lname}");
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }
}