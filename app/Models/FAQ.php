<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    protected $table = 'f_a_q_s';


    protected $fillable = [
        'question',
        'answer',
        'is_active',
        'ordering',
    ];

    /**
     * Scope: Only active FAQs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
