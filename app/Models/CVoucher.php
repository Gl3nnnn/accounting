<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CVoucher extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'c_voucher_h';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'cv_no',
        'cv_date',
        'supplier_id',
        'requested_by_id',
        'verified_by_id',
        'net_payment',
        'check_no',
        'bank_account_id',
        'date_paid',
        'remarks',
        'void',
        'login_id',
        'last_update',
        'prepared_by_id',
        'noted_by_id',
        'approved_by_id',
        'received_by_id',
        'printed',
        'p_order_h_id',
        'sup_si_no',
        'sup_or_no',
        'vat_amt',
        'non_vat_amt',
        'vatable_amt',
        'input_vat',
        'payee_employee_id',
        'status',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'cv_date' => 'date',
            'date_paid' => 'date',
            'net_payment' => 'decimal:2',
            'vat_amt' => 'decimal:2',
            'non_vat_amt' => 'decimal:2',
            'vatable_amt' => 'decimal:2',
            'input_vat' => 'decimal:2',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(CVoucherDetail::class, 'c_voucher_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (CVoucher $voucher) {
            $voucher->details()->delete();
        });
    }
}