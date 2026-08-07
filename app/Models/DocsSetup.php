<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocsSetup extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'docs_setup';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'doc_type',
        'doc_name',
        'prefix',
        'next_no',
        'min_length',
        'suffix',
        'auto_series',
        'active',
        'login_id',
        'last_update',
    ];

    protected function casts(): array
    {
        return [
            'auto_series' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    public function generateNextNumber(): string
    {
        $number = str_pad($this->next_no, $this->min_length, '0', STR_PAD_LEFT);
        return ($this->prefix ?? '') . $number . ($this->suffix ?? '');
    }
}