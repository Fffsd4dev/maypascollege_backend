<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class PasswordResetToken extends Model
{
    protected $fillable = ['otp', 'user_id', 'purpose'];
    public $timestamps = true;
protected $table ='password_reset';
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Generate a new OTP token for a specific purpose (e.g., password or email confirmation).
     */
    public static function generateForUser(int $userId, string $purpose = 'password'): self
    {
        // Delete all existing tokens for this user and purpose
        static::where('user_id', $userId)->where('purpose', $purpose)->delete();

        // Generate new 6-digit OTP
        $otp = random_int(100000, 999999);

        return static::create([
            'user_id' => $userId,
            'otp' => $otp,
            'purpose' => $purpose,
        ]);
    }

    /**
     * Check if the token is expired (older than 5 minutes).
     */
    public function isExpired(): bool
    {
        return $this->created_at->lt(now()->subMinutes(5));
    }

    /**
     * Scope: Filter by purpose.
     */
    public function scopeForPurpose($query, string $purpose)
    {
        return $query->where('purpose', $purpose);
    }

    /**
     * Relationship to User model.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
