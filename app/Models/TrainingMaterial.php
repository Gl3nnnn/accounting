<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingMaterial extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'course_h_file';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'file_name',
        'file_desc',
        'course_h_id',
        'day_no',
        'added',
        'file_category',
        'revision_no',
    ];

    protected function casts(): array
    {
        return [
            'added' => 'date',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_h_id', 'id');
    }
}
