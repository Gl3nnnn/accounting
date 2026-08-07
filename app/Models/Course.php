<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'course_h';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'code_course_h',
        'desc_course_h',
        'course_category_id',
        'no_of_days',
        'max_students',
        'min_students',
        'cert_course_title',
        'cert_body_text',
        'cert_font_size',
        'remarks',
        'on_hold',
        'std_fee',
        'max_discount',
        'allow_promo',
        'updated_by',
        'last_update',
        'non_mem_rate',
        'mem_rate',
        'cash_inc',
        'report_file',
        'group_name',
        'doc_id',
        'no_of_hours',
        'w_sat',
        'cert_body_header',
        'tcroa',
        'align',
        'dollar_rate',
        'deb_gl_account_id',
        'cred_gl_account_id',
        'align_h',
        'modules',
        'in_quota',
        'acctng_course_cat_id',
        'furuno',
        'danish',
        'dollar',
        'active',
        'desc_short',
        'featured',
        'w_srn',
    ];

    protected function casts(): array
    {
        return [
            'no_of_days' => 'decimal:2',
            'std_fee' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'non_mem_rate' => 'decimal:2',
            'mem_rate' => 'decimal:2',
            'cash_inc' => 'decimal:2',
            'dollar_rate' => 'decimal:2',
        ];
    }

    public function materials()
    {
        return $this->hasMany(TrainingMaterial::class, 'course_h_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id', 'id');
    }

    public function accountingCategory()
    {
        return $this->belongsTo(AccountingCourseCategory::class, 'acctng_course_cat_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
