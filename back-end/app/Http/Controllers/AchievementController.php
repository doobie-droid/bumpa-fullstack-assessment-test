<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Models\Achievement;
use App\Models\User;

class AchievementController extends Controller
{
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
        ]);
    }
}
