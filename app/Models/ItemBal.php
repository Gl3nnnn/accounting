<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class ItemBal extends Model
{
    use HasUuid;

    protected $table = 'item_bal';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'item_id',
        'as_of',
        'unit',
        'bal',
        'item_category_id',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'as_of' => 'date',
            'bal' => 'decimal:0',
        ];
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}

