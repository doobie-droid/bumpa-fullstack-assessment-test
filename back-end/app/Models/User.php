<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use Notifiable;
    use HasUuids;
    use HasApiTokens;

    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            $user->beneficiary_code = 'RC-' . strtoupper(Str::random(10));
        });
    }
    public function achievements(): HasMany
    {
        return $this->hasMany(UserAchievement::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function getUnlockedAchievements()
    {
        return $this->achievements()->with('achievement')->get()
            ->pluck('achievement.name')->toArray();
    }

    public function getNextAvailableAchievements()
    {
        $unlockedIds = $this->achievements()->pluck('achievement_id');
        return Achievement::whereNotIn('id', $unlockedIds)
            ->pluck('name')->toArray();
    }
    public function currentBadge(): BelongsTo
    {
        return $this->belongsTo(Badge::class, 'current_badge_id');
    }
    public function getNextBadge()
    {
        $currentLevel = $this->currentBadge ? $this->currentBadge->level : 0;
        return Badge::where('level', $currentLevel + 1)->first();
    }

    public function getRemainingToUnlockNextBadge()
    {
        $nextBadge = $this->getNextBadge();
        if (!$nextBadge) return 0;

        return max(0, $nextBadge->required_spent - $this->total_spent);
    }
}
