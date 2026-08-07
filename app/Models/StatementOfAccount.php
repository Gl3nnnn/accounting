<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StatementOfAccount extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'soa_h';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'soa_no',
        'customer_h_id',
        'soa_date',
        'period_from',
        'period_to',
        'total_charges',
        'total_credits',
        'total_amount_due',
        'status',
        'soa_h_remarks',
        'login_id',
        'last_update',
    ];

    protected function casts(): array
    {
        return [
            'soa_date' => 'date',
            'period_from' => 'date',
            'period_to' => 'date',
            'total_charges' => 'decimal:2',
            'total_credits' => 'decimal:2',
            'total_amount_due' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (StatementOfAccount $soa) {
            $soa->details()->delete();
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_h_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(StatementOfAccountDetail::class, 'soa_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }
}