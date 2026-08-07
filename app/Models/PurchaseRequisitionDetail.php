<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseRequisitionDetail extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'p_requisition_d';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'p_requisition_h_id',
        'item_id',
        'quantity',
        'estimated_price',
    ];

    // Map legacy attribute names (quantity/estimated_price) to actual DB columns (qty/unit_cost)
    public function getQuantityAttribute()
    {
        return $this->attributes['qty'] ?? null;
    }

    public function setQuantityAttribute($value)
    {
        $this->attributes['qty'] = $value;
    }

    public function getEstimatedPriceAttribute()
    {
        return $this->attributes['unit_cost'] ?? null;
    }

    public function setEstimatedPriceAttribute($value)
    {
        $this->attributes['unit_cost'] = $value;
    }

    public function requisition()
    {
        return $this->belongsTo(PurchaseRequisition::class, 'p_requisition_h_id', 'id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}