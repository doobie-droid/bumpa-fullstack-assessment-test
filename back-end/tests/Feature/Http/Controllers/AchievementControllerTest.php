<?php

namespace Tests\Feature\Controllers;

use App\Models\Achievement;
use App\Models\Badge;
use App\Models\User;
use App\Models\UserAchievement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AchievementControllerTest extends TestCase
{

    public function test_get_user_achievements_returns_correct_values()
    {
        $user = User::factory()->create(['total_spent' => 50]);

        $currentBadge = Badge::factory()->create([
            'name' => 'Bronze',
            'level' => 1,
            'required_spent' => 0,
        ]);
        $nextBadge = Badge::factory()->create([
            'name' => 'Silver',
            'level' => 2,
            'required_spent' => 100,
        ]);

        $user->current_badge_id = $currentBadge->id;
        $user->save();

        $achievement1 = Achievement::factory()->create(['name' => 'First Purchase']);
        $achievement2 = Achievement::factory()->create(['name' => 'Big Spender']);

        UserAchievement::factory()->create([
            'user_id' => $user->id,
            'achievement_id' => $achievement1->id,
        ]);

        $response = $this->getJson(route('users.achievements', ['user' => $user->id]));

        $response->assertStatus(200);

        $json = $response->json();

        $this->assertEquals(['First Purchase'], $json['unlocked_achievements']);

        $this->assertEquals(['Big Spender'], $json['next_available_achievements']);

        $this->assertEquals('Bronze', $json['current_badge']);

        $this->assertEquals('Silver', $json['next_badge']);

        $this->assertEquals(50, $json['remaining_to_unlock_next_badge']);
    }
}
