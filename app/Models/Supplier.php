<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'supplier';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'supplier_no',
        'company',
        'st_address',
        'tin_no',
        'email',
        'website',
        'type',
        'supplier_tax_type_id',
        'terms',
        'credit_limit',
        'contact_fname',
        'contact_mname',
        'contact_lname',
        'contact_dept',
        'mobile',
        'landline',
        'fax_no',
        'login_id',
        'accredited',
    ];

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }
}
