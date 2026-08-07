<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'position';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_position',
        'name_position',
        'rate',
        'login_id',
        'last_update',
        'desc_position',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'position_id', 'id');
    }
}