<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseCategory extends Model
{
    // If these are the fields
    protected $fillable = [
        'name',
        'excerpt',
        'description',
        'user_id', // only if categories belong to users
        'featured_image_path',
    ];

    // Eager load related models
    protected $with = ['user', 'courses'];

    /**
     * Get the user that owns the course category.
     * Uncomment this only if course categories belong to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the courses for the category.
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
