<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'featured_image_path',
        'user_id',
        'status',
    ];

    /**
     * Get the author of the blog post.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
