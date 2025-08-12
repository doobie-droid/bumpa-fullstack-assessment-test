<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Models\Achievement;
use App\Models\User;

class AchievementController extends Controller
{
    /**
     * Get a user's achievements and badge status by user ID.
     *
     * Returns the user's unlocked achievements, next available achievements,
     * current badge, next badge, and remaining amount to unlock the next badge.
     *
     * @group Achievements
     * @unauthenticated
     *
     * @response 200 {
     *   "unlocked_achievements": ["First Purchase", "Big Spender"],
     *   "next_available_achievements": ["Loyal Customer", "High Roller"],
     *   "current_badge": "Bronze",
     *   "next_badge": "Silver",
     *   "remaining_to_unlock_next_badge": 500.00
     * }
     *
     * @response 404 {
     *   "message": "No query results for model [App\\Models\\User] 123e4567-e89b-12d3-a456-426614174000"
     * }
     */
    public function getUserAchievements(string $userId)
    {
        $user = User::with(['currentBadge', 'achievements.achievement'])->findOrFail($userId);

        $nextBadge = $user->getNextBadge();

        return response()->json([
            'unlocked_achievements' => $user->getUnlockedAchievements(),
            'next_available_achievements' => $user->getNextAvailableAchievements(),
            'current_badge' => $user->currentBadge ? $user->currentBadge->name : 'None',
            'next_badge' => $nextBadge ? $nextBadge->name : 'None',
            'remaining_to_unlock_next_badge' => $user->getRemainingToUnlockNextBadge(),
            'user_stats' => [
                'total_spent' => $user->total_spent,
                'purchase_count' => $user->purchases()->count(),
                'current_badge_icon' => $user->currentBadge ? $user->currentBadge->icon : '🥉',
                'next_badge_icon' => $nextBadge ? $nextBadge->icon : null,
            ]
        ]);
    }
}
