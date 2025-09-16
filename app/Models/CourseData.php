<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseData extends Model
{
    //
    protected $table = 'course_data';
    protected $fillable = ['course_id', 'course_info_key', 'course_info_value'];
    //created_at does not update
}
