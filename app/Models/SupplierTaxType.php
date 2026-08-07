<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupplierTaxType extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'supplier_tax_type';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code_supplier_tax_type',
        'desc_supplier_tax_type',
        'tax_pct',
        'active',
        'login_id',
        'last_update',
    ];
}