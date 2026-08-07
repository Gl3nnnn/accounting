<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'customer_h';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_customer_h',
        'company',
        'address',
        'owner',
        'email',
        'website',
        'contact_nos',
        'lic_valid_from',
        'lic_valid_to',
        'priority',
        'group_code',
        'vessels',
        'seafarers',
        'doc_id',
        'iso_std',
        'anniversary',
        'internal_train',
        'current_trainors',
        'remarks',
        'train_plan',
        'photo_file',
        'updated_by',
        'last_update',
        'iso_type',
        'salesman_id',
        'area',
        'attention',
        'bill_to',
        'wtax_mult',
        'terms',
        'active',
        'tin_no',
        'deck_mngt',
        'deck_operational',
        'deck_support',
        'engine_mngt',
        'engine_operational',
        'engine_support',
        'steward_chief',
        'steward_messman',
        'sales_date',
        'ocular_date',
        'accred_date',
        'agrmnt_date',
        'sales_remarks',
        'ocular_remarks',
        'accred_remarks',
        'agrmnt_remarks',
    ];

    protected function casts(): array
    {
        return [
            'lic_valid_from' => 'date',
            'lic_valid_to' => 'date',
            'anniversary' => 'date',
            'sales_date' => 'date',
            'ocular_date' => 'date',
            'accred_date' => 'date',
            'agrmnt_date' => 'date',
        ];
    }

    public function contacts()
    {
        return $this->hasMany(CustomerContact::class, 'customer_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
