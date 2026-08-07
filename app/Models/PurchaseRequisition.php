<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class PurchaseRequisition extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'p_requisition_h';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'pr_no',
        'req_no',
        'pr_date',
        'req_date',
        'department_id',
        'employee_id',
        'supplier_id',
        'remarks',
        'void',
        'status',
        'login_id',
        'last_update',
        'pickup_type',
        'approved_by_id',
        'date_needed',
        'pr_amt',
        'in_vat',
        'budget_exp',
        'noted_by_id',
        'reason',
        'processed_by_id',
        'recommended_by_id',
        'br_no',
        'supplier_remarks',
    ];

    protected function casts(): array
    {
        return [
            'date_needed' => 'date',
            'pr_amt' => 'decimal:2',
            'in_vat' => 'decimal:2',
        ];
    }

    // Map legacy attribute names (req_no/req_date) to actual DB columns (pr_no/pr_date)
    public function getReqNoAttribute()
    {
        return $this->attributes['pr_no'] ?? null;
    }

    public function setReqNoAttribute($value)
    {
        $this->attributes['pr_no'] = $value;
    }

    public function getReqDateAttribute()
    {
        $value = $this->attributes['pr_date'] ?? null;
        return $value ? Carbon::parse($value) : null;
    }

    public function setReqDateAttribute($value)
    {
        $this->attributes['pr_date'] = $value;
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(PurchaseRequisitionDetail::class, 'p_requisition_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (PurchaseRequisition $requisition) {
            $requisition->items()->delete();
        });
    }
}