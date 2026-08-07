<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomerTaxType extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'customer_tax_type';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code_customer_tax_type',
        'desc_customer_tax_type',
        'tax_pct',
        'active',
        'login_id',
        'last_update',
    ];
}