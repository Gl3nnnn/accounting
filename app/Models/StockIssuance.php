<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockIssuance extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'stock_issuance_h';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'si_no',
        'issuance_date',
        'requisition_id',
        'department_id',
        'total_amount',
        'status',
        'remarks',
        'login_id',
        'last_update',
    ];

    protected function casts(): array
    {
        return [
            'issuance_date' => 'date',
        ];
    }

    public function requisition()
    {
        return $this->belongsTo(StockRequisition::class, 'requisition_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(StockIssuanceDetail::class, 'stock_issuance_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (StockIssuance $issuance) {
            foreach ($issuance->details as $detail) {
                $item = $detail->item;
                if ($item) {
                    $item->on_hand = max(0, (float) $item->on_hand + (float) $detail->quantity);
                    $item->save();
                }
            }
            $issuance->details()->delete();
        });
    }
}