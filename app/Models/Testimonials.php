<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonials extends Model
{
    //
    
    protected $fillable = [
    'student_name',
    'course_id',
    'content',
    'rating',
    'is_approved',
    'student_photo',
];

}
