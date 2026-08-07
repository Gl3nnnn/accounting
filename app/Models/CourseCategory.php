<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseCategory extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'course_category';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_course_category',
        'desc_course_category',
        'remarks',
        'updated_by',
        'last_update',
        'photo_file',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class, 'course_category_id', 'id');
    }
}
