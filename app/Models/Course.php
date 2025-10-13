<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = [
        'course_category_id',
        'title',
        'excerpt',
        'description',
        'price',
        'discount_price',
        'featured_image_path',
    ];
protected $table = 'course';
    /**
     * Get the category this course belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }
    public function courseData()
    {
        return $this->hasMany(CourseData::class, 'course_id');
    }
}
