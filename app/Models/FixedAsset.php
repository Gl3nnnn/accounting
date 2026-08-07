<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FixedAsset extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'fixed_asset';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_fixed_asset',
        'desc_fixed_asset',
        'asset_category_id',
        'fixed_asset_location_id',
        'date_acquired',
        'acquisition_cost',
        'useful_life',
        'depreciation_method',
        'depreciation_rate',
        'accumulated_depreciation',
        'book_value',
        'salvage_value',
        'debit_gl_account_id',
        'credit_gl_account_id',
        'depreciation_gl_account_id',
        'login_id',
        'last_update',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'date_acquired' => 'date',
            'acquisition_cost' => 'decimal:2',
            'accumulated_depreciation' => 'decimal:2',
            'book_value' => 'decimal:2',
            'salvage_value' => 'decimal:2',
            'depreciation_rate' => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id', 'id');
    }

    public function location()
    {
        return $this->belongsTo(FixedAssetLocation::class, 'fixed_asset_location_id', 'id');
    }

    public function debitAccount()
    {
        return $this->belongsTo(GlAccount::class, 'debit_gl_account_id', 'id');
    }

    public function creditAccount()
    {
        return $this->belongsTo(GlAccount::class, 'credit_gl_account_id', 'id');
    }

    public function depreciationAccount()
    {
        return $this->belongsTo(GlAccount::class, 'depreciation_gl_account_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }
}