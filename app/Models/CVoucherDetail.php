<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class CVoucherDetail extends Model
{
    use HasUuid;

    protected $table = 'c_voucher_d';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'c_voucher_h_id',
        'invoice_id',
        'amount',
        'tax_amount',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'debit_amt' => 'decimal:2',
            'credit_amt' => 'decimal:2',
            'date_cleared' => 'date',
            'check_date' => 'date',
            't_voucher' => 'decimal:2',
        ];
    }

    public function voucher()
    {
        return $this->belongsTo(CVoucher::class, 'c_voucher_h_id', 'id');
    }

    public function invoice()
    {
        return $this->belongsTo(SupplierInvoice::class, 'invoice_id', 'id');
    }
}