<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturedCoursesModel extends Model
{
    protected $fillable = ['course_id', 'priority_number'];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
