<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockRequisition extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'stock_requisition_h';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'req_no',
        'req_date',
        'department_id',
        'employee_id',
        'status',
        'remarks',
        'void',
        'login_id',
        'last_update',
        'approved_by_id',
        'released_by_id',
        'received_by_id',
        'completed',
        'date_needed',
    ];

    protected function casts(): array
    {
        return [
            'req_date' => 'date',
            'date_needed' => 'date',
        ];
    }

    // Map req_no to actual database column sr_no
    public function getReqNoAttribute()
    {
        return $this->attributes['sr_no'] ?? null;
    }

    public function setReqNoAttribute($value)
    {
        $this->attributes['sr_no'] = $value;
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(StockRequisitionDetail::class, 'stock_requisition_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (StockRequisition $requisition) {
            $requisition->details()->delete();
        });
    }
}