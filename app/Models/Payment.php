<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'payment_h';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'pay_no',
        'supplier_id',
        'payment_date',
        'or_no',
        'or_date',
        'customer_h_id',
        'amount_paid',
        'check_no',
        'check_date',
        'bank_name',
        'bank_acct_name',
        'total_amount',
        'status',
        'remarks',
        'login_id',
        'last_update',
    ];

    // Backward-compatible accessors so existing blade views keep working
    public function getPayNoAttribute()
    {
        return $this->attributes['pay_no'] ?? $this->attributes['or_no'] ?? null;
    }

    public function getPaymentDateAttribute()
    {
        $value = $this->attributes['payment_date'] ?? $this->attributes['or_date'] ?? null;
        return $value ? \Illuminate\Support\Carbon::parse($value) : null;
    }

    public function getTotalAmountAttribute()
    {
        return $this->attributes['total_amount'] ?? $this->attributes['amount_paid'] ?? 0;
    }

    public function getBankNameAttribute()
    {
        return $this->attributes['bank_name'] ?? $this->attributes['bank_acct_name'] ?? null;
    }

    protected function casts(): array
    {
        return [
            'or_date' => 'date',
            'payment_date' => 'date',
            'check_date' => 'date',
            'total_amount' => 'decimal:2',
            'last_update' => 'datetime',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_h_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(PaymentDetail::class, 'payment_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (Payment $payment) {
            $payment->details()->delete();
        });
    }
}