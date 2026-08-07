<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookItem extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'book_item';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'prop_code',
        'book_id',
        'location',
        'department_id',
        'date_acquired',
        'purchase_price',
        'warranty_days',
        'remarks',
        'life_span',
        'p_order_h_id',
        'login_id',
        'last_update',
    ];

    protected function casts(): array
    {
        return [
            'date_acquired' => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'id');
    }
}
