<?php

namespace Tests\Unit\Models;

use App\Models\Achievement;
use App\Models\Badge;
use App\Models\User;
use App\Models\UserAchievement;
use Tests\TestCase;

class UserTest extends TestCase
{

    public function test_get_unlocked_achievements_returns_achievement_names()
    {
        $user = User::factory()->create();

        $achievement = Achievement::factory()->create(['name' => 'First Purchase']);
        UserAchievement::factory()->create([
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
        ]);

        $result = $user->getUnlockedAchievements();

        $this->assertIsArray($result);
        $this->assertContains('First Purchase', $result);
    }

    public function test_get_next_available_achievements_returns_unlocked_achievement_names_excluded()
    {
        $user = User::factory()->create();

        $achievement1 = Achievement::factory()->create(['name' => 'First Purchase']);
        $achievement2 = Achievement::factory()->create(['name' => 'Big Spender']);

        UserAchievement::factory()->create([
            'user_id' => $user->id,
            'achievement_id' => $achievement1->id,
        ]);

        $result = $user->getNextAvailableAchievements();

        $this->assertIsArray($result);
        $this->assertContains('Big Spender', $result);
        $this->assertNotContains('First Purchase', $result);
    }

    public function test_current_badge_returns_badge_relation_or_null()
    {
        $user = User::factory()->create();

        $badge = Badge::factory()->create();
        $user->current_badge_id = $badge->id;
        $user->save();

        $this->assertInstanceOf(Badge::class, $user->currentBadge);
        $this->assertEquals($badge->id, $user->currentBadge->id);
    }

    public function test_get_next_badge_returns_next_badge_or_null()
    {
        $user = User::factory()->create();

        $badge1 = Badge::factory()->create(['level' => 1]);
        $badge2 = Badge::factory()->create(['level' => 2]);
        $user->current_badge_id = $badge1->id;
        $user->save();

        $nextBadge = $user->getNextBadge();

        $this->assertInstanceOf(Badge::class, $nextBadge);
        $this->assertEquals(2, $nextBadge->level);
    }

    public function test_get_next_badge_returns_null_if_no_next()
    {
        $user = User::factory()->create();

        $this->assertNull($user->getNextBadge());
    }

    public function test_get_remaining_to_unlock_next_badge_returns_correct_amount()
    {
        $user = User::factory()->create(['total_spent' => 50]);

        $badge1 = Badge::factory()->create(['level' => 1, 'required_spent' => 0]);
        $badge2 = Badge::factory()->create(['level' => 2, 'required_spent' => 100]);

        $user->current_badge_id = $badge1->id;
        $user->save();

        $remaining = $user->getRemainingToUnlockNextBadge();

        $this->assertEquals(50, $remaining);
    }

    public function test_get_remaining_to_unlock_next_badge_returns_zero_if_no_next_badge()
    {
        $user = User::factory()->create(['total_spent' => 50]);

        $this->assertEquals(0, $user->getRemainingToUnlockNextBadge());
    }

    public function test_get_remaining_to_unlock_next_badge_returns_zero_if_already_met_requirement()
    {
        $user = User::factory()->create(['total_spent' => 150]);

        $badge1 = Badge::factory()->create(['level' => 1, 'required_spent' => 0]);
        $badge2 = Badge::factory()->create(['level' => 2, 'required_spent' => 100]);

        $user->current_badge_id = $badge1->id;
        $user->save();

        $remaining = $user->getRemainingToUnlockNextBadge();

        $this->assertEquals(0, $remaining);
    }
}
