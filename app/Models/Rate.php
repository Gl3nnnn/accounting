<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rate extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'rates';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'as_of',
        'dollar_rate',
    ];

    protected function casts(): array
    {
        return [
            'dollar_rate' => 'decimal:2',
        ];
    }
}
