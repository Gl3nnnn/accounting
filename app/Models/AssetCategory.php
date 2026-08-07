<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssetCategory extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'asset_category';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_asset_category',
        'name_asset_category',
        'useful_life',
        'depreciation_method',
        'depreciation_rate',
        'login_id',
        'last_update',
    ];

    public function assets()
    {
        return $this->hasMany(FixedAsset::class, 'asset_category_id', 'id');
    }
}