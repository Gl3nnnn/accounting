<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountingCourseCategory extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'acctng_course_cat';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name_acctng_course_cat',
        'prio',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class, 'acctng_course_cat_id', 'id');
    }
}
