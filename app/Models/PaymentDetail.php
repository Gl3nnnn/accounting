<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasUuid;

    protected $table = 'payment_d';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'payment_h_id',
        'p_invoice_h_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_h_id', 'id');
    }

    public function invoice()
    {
        return $this->belongsTo(SupplierInvoice::class, 'p_invoice_h_id', 'id');
    }
}