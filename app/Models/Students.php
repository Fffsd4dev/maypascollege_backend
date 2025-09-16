<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    //
    protected $fillable = ['firstName','lastName','email','phone','country_code', 'course_id','payment_method','payment_ref'];
}
