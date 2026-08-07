<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'book';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'isbn_no',
        'title',
        'author',
        'purchase_price',
        'format',
        'date_acquired',
        'login_id',
        'last_update',
        'publisher',
        'ref_no',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'date_acquired' => 'date',
        ];
    }

    public function copies()
    {
        return $this->hasMany(BookItem::class, 'book_id', 'id');
    }
}
