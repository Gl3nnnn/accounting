<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class JournalH extends Model
{
    use HasUuid;

    protected $table = 'journal_h';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'jv_no',
        'trans_date',
        'remarks',
        'is_posted',
        'login_id',
        'last_update',
    ];

    public function details()
    {
        return $this->hasMany(JournalD::class, 'journal_h_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }
}

