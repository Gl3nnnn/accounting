<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class StatementOfAccountDetail extends Model
{
    use HasUuid;

    protected $table = 'soa_d';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'soa_h_id',
        'trans_date',
        'trans_no',
        'trans_type',
        'description',
        'charges',
        'credits',
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'trans_date' => 'date',
            'charges' => 'decimal:2',
            'credits' => 'decimal:2',
            'balance' => 'decimal:2',
        ];
    }

    public function statement()
    {
        return $this->belongsTo(StatementOfAccount::class, 'soa_h_id', 'id');
    }
}