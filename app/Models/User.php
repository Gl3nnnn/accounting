<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuid;

    protected $table = 'login';
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'login_name',
        'login_pass',
        'password',
        'is_admin',
        'login_type_id',
        'employee_id',
        'filename',
        'password_upgraded_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'login_pass',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password_upgraded_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function loginType()
    {
        return $this->belongsTo(LoginType::class, 'login_type_id', 'id');
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin === 'Y' || ($this->loginType && $this->loginType->is_admin === 'Y');
    }
}
