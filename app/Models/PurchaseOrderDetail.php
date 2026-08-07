<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
    use HasUuid;

    protected $table = 'p_order_d';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'p_order_h_id',
        'item_id',
        'quantity',
        'unit_price',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
        ];
    }

    // Map legacy attribute names to actual DB columns
    public function getQuantityAttribute()
    {
        return $this->attributes['qty'] ?? null;
    }

    public function setQuantityAttribute($value)
    {
        $this->attributes['qty'] = $value;
    }

    public function getUnitPriceAttribute()
    {
        return $this->attributes['unit_cost'] ?? null;
    }

    public function setUnitPriceAttribute($value)
    {
        $this->attributes['unit_cost'] = $value;
    }

    public function getRemarksAttribute()
    {
        return $this->attributes['particulars'] ?? null;
    }

    public function setRemarksAttribute($value)
    {
        $this->attributes['particulars'] = $value;
    }

    public function order()
    {
        return $this->belongsTo(PurchaseOrder::class, 'p_order_h_id', 'id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}