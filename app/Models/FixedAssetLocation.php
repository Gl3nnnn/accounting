<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FixedAssetLocation extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'fixed_asset_location';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name_fixed_asset_location',
        'desc_fixed_asset_location',
        'login_id',
        'last_update',
        'created_at',
        'updated_at',
    ];

    public function assets()
    {
        return $this->hasMany(FixedAsset::class, 'fixed_asset_location_id', 'id');
    }
}