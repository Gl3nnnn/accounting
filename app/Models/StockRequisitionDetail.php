<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class StockRequisitionDetail extends Model
{
    use HasUuid;

    protected $table = 'stock_requisition_d';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'stock_requisition_h_id',
        'item_id',
        'quantity',
        'remarks',
    ];

    // Map quantity to actual database column qty
    public function getQuantityAttribute()
    {
        return $this->attributes['qty'] ?? null;
    }

    public function setQuantityAttribute($value)
    {
        $this->attributes['qty'] = $value;
    }

    public function requisition()
    {
        return $this->belongsTo(StockRequisition::class, 'stock_requisition_h_id', 'id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}