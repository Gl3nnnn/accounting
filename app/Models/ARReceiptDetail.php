<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class ARReceiptDetail extends Model
{
    use HasUuid;

    protected $table = 'a_receipt_d';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'a_receipt_h_id',
        'soa_h_id',
        'amountApplied',
    ];

    protected function casts(): array
    {
        return [
            'amountApplied' => 'decimal:2',
        ];
    }

    public function receipt()
    {
        return $this->belongsTo(ARReceipt::class, 'a_receipt_h_id', 'id');
    }

    public function statementOfAccount()
    {
        return $this->belongsTo(StatementOfAccount::class, 'soa_h_id', 'id');
    }
}