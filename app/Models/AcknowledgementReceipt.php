<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcknowledgementReceipt extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'ack_rec';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'ack_rec_no',
        'date_ack_rec',
        'particulars',
        'vat_amt',
        'non_vat_amt',
        'vatable_amt',
        'input_vat',
        'cost_center_id',
        'prepared_by_id',
        'received_by_id',
        'noted_by_id',
        'c_voucher_h_id',
        'sup_si_no_ar',
        'sup_or_no_ar',
        'supplier_id',
    ];

    protected function casts(): array
    {
        return [
            'date_ack_rec' => 'date',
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

    public function costCenter()
    {
        return $this->belongsTo(CostCenter::class, 'cost_center_id', 'id');
    }
}
