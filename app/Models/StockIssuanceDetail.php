<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIssuanceDetail extends Model
{
    protected $table = 'stock_issuance_d';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'stock_issuance_h_id',
        'item_id',
        'quantity',
        'unit_cost',
        'total_cost',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
        ];
    }

    public function issuance()
    {
        return $this->belongsTo(StockIssuance::class, 'stock_issuance_h_id', 'id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}