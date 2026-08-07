<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoginType extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'login_type';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_login_type',
        'desc_login_type',
        'is_admin',
        'accounting',
        'documents',
        'fixed_assets',
        'hris',
        'manufacturing',
        'project',
        'purchasing',
        'scheduling',
        'services',
        'trading',
        'access_level',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'login_type_id', 'id');
    }
}
