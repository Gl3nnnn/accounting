<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalD extends Model
{
    protected $table = 'journal_d';

    public $timestamps = false;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'journal_h_id',
        'deb_gl_account_id',
        'deb_amount',
        'cred_gl_account_id',
        'cred_amount',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = uniqid('jd-');
            }
        });
    }

    public function debGlAccount()
    {
        return $this->belongsTo(GlAccount::class, 'deb_gl_account_id', 'id');
    }

    public function credGlAccount()
    {
        return $this->belongsTo(GlAccount::class, 'cred_gl_account_id', 'id');
    }
}

