<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'item';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_item',
        'desc_item',
        'unit',
        'unit_cost',
        'login_id',
        'last_update',
        'item_category_id',
        'brand',
        'reorder',
        'overstock',
        'on_hand',
        'on_hand_update',
        'active',
        'month_life',
        'on_order',
    ];

    protected function casts(): array
    {
        return [
            'unit_cost' => 'decimal:2',
            'on_hand_update' => 'date',
        ];
    }

    public function category()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    public function balances()
    {
        return $this->hasMany(ItemBal::class, 'item_id', 'id');
    }
}