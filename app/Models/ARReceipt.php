<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ARReceipt extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'a_receipt_h';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'ar_no',
        'customer_id',
        'receipt_date',
        'check_no',
        'check_date',
        'bank_name',
        'total_amount',
        'status',
        'remarks',
        'login_id',
        'last_update',
    ];

    protected function casts(): array
    {
        return [
            'receipt_date' => 'date',
            'check_date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(ARReceiptDetail::class, 'a_receipt_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (ARReceipt $receipt) {
            $receipt->details()->delete();
        });
    }
}