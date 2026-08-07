<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomerContact extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'customer_d';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'fname',
        'mname',
        'lname',
        'contact_nos_d',
        'birth_date',
        'position',
        'address_d',
        'as_of',
        'customer_h_id',
        'inactive',
        'email_d',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'as_of' => 'date',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_h_id', 'id');
    }
}
