<?php

namespace App\Services;

use App\Models\User;
use App\Models\Achievement;
use App\Models\Badge;
use App\Models\UserAchievement;
use App\Events\AchievementUnlocked;
use App\Events\BadgeUnlocked;
use Illuminate\Support\Facades\DB;
use App\Enums\Achievement\Type;

class AchievementService
{
    public function checkAndUnlockAchievements(User $user)
    {
        $achievements = Achievement::all();
        $unlockedAchievementIds = $user->achievements()->pluck('achievement_id')->toArray();

        foreach ($achievements as $achievement) {
            if (in_array($achievement->id, $unlockedAchievementIds)) {
                continue;
            }

            if ($this->shouldUnlockAchievement($user, $achievement)) {
                $this->unlockAchievement($user, $achievement);
            }
        }

        $this->checkAndUnlockBadge($user);
    }

    private function shouldUnlockAchievement(User $user, Achievement $achievement): bool
    {
        return match ($achievement->type) {
            TYPE::TOTAL_SPENT->value => $user->total_spent >= $achievement->required_value,
            TYPE::PURCHASE_COUNT->value => $user->purchases->count() >= $achievement->required_value,
            TYPE::TOTAL_SPENT_IN_SINGLE_PURCHASE->value => $user->purchases->contains(fn($purchase) => $purchase->amount >= $achievement->required_value),
            TYPE::ITEMS_PURCHASED->value => $user->purchases->sum('items_count') >= $achievement->required_value,
            default => false
        };
    }

    private function unlockAchievement(User $user, Achievement $achievement)
    {
        UserAchievement::create([
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
        ]);

        event(new AchievementUnlocked($user, $achievement));
    }

    private function checkAndUnlockBadge(User $user)
    {
        $currentBadgeLevel = $user->currentBadge ? $user->currentBadge->level : 0;

        $totalSpent = is_numeric($user->total_spent) ? $user->total_spent : 0;

        $nextBadge = Badge::where('level', $currentBadgeLevel + 1)
            ->where('required_spent', '<=', $totalSpent)
            ->first();

        if ($nextBadge) {
            $user->update(['current_badge_id' => $nextBadge->id]);
            event(new BadgeUnlocked($user, $nextBadge));
        }
    }

}
