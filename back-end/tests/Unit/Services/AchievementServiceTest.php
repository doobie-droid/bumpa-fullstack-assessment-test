<?php


namespace Tests\Unit\Services;

use App\Enums\Achievement\Type;
use App\Events\AchievementUnlocked;
use App\Events\BadgeUnlocked;
use App\Models\Achievement;
use App\Models\Badge;
use App\Models\Purchase;
use App\Models\User;
use App\Models\UserAchievement;
use App\Services\AchievementService;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class AchievementServiceTest extends TestCase
{
    protected AchievementService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AchievementService();
    }

    public function test_it_unlocks_total_spent_achievement_and_fires_event()
    {
        Event::fake();

        $user = User::factory()->create(['total_spent' => 1000]);

        $achievement = Achievement::factory()->create([
            'type' => Type::TOTAL_SPENT->value,
            'required_value' => 500,
        ]);

        $this->service->checkAndUnlockAchievements($user);

        $this->assertDatabaseHas('user_achievements', [
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
        ]);

        Event::assertDispatched(AchievementUnlocked::class, function ($event) use ($user, $achievement) {
            return $event->user->id === $user->id && $event->achievement->id === $achievement->id;
        });
    }

    public function test_it_does_not_unlock_achievement_if_already_unlocked()
    {
        Event::fake();

        $user = User::factory()->create(['total_spent' => 1000]);

        $achievement = Achievement::factory()->create([
            'type' => Type::TOTAL_SPENT->value,
            'required_value' => 500,
        ]);

        UserAchievement::factory()->create([
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
        ]);

        $this->service->checkAndUnlockAchievements($user);

        Event::assertNotDispatched(AchievementUnlocked::class);
    }

    public function test_it_unlocks_purchase_count_achievement()
    {
        Event::fake();

        $user = User::factory()->create();

        $achievement = Achievement::factory()->create([
            'type' => Type::PURCHASE_COUNT->value,
            'required_value' => 3,
        ]);

        Purchase::factory()->count(4)->create(['user_id' => $user->id]);

        $user->load('purchases');

        $this->service->checkAndUnlockAchievements($user);

        $this->assertDatabaseHas('user_achievements', [
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
        ]);

        Event::assertDispatched(AchievementUnlocked::class);
    }

    public function test_it_unlocks_total_spent_in_single_purchase_achievement(): void
    {
        Event::fake();

        $user = User::factory()->create();

        $achievement = Achievement::factory()->create([
            'type' => Type::TOTAL_SPENT_IN_SINGLE_PURCHASE->value,
            'required_value' => 5000,
        ]);

        Purchase::factory()->create([
            'user_id' => $user->id,
            'amount' => 6000,
        ]);

        $user->load('purchases');

        $this->service->checkAndUnlockAchievements($user);

        $this->assertDatabaseHas('user_achievements', [
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
        ]);

        Event::assertDispatched(AchievementUnlocked::class);
    }

    public function test_it_unlocks_items_purchased_achievement()
    {
        Event::fake();

        $user = User::factory()->create();

        $achievement = Achievement::factory()->create([
            'type' => Type::ITEMS_PURCHASED->value,
            'required_value' => 10,
        ]);

        Purchase::factory()->create([
            'user_id' => $user->id,
            'items_count' => 6,
        ]);

        Purchase::factory()->create([
            'user_id' => $user->id,
            'items_count' => 5,
        ]);

        $user->load('purchases');

        $this->service->checkAndUnlockAchievements($user);

        $this->assertDatabaseHas('user_achievements', [
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
        ]);

        Event::assertDispatched(AchievementUnlocked::class);
    }

    public function test_it_unlocks_badge_when_required_spent_is_met()
    {
        Event::fake();

        $user = User::factory()->create(['total_spent' => 1000]);

        $badge1 = Badge::factory()->create([
            'level' => 1,
            'required_spent' => 500,
        ]);

        $badge2 = Badge::factory()->create([
            'level' => 2,
            'required_spent' => 2000,
        ]);

        $user->update(['current_badge_id' => null]);

        $this->service->checkAndUnlockAchievements($user);

        $user->refresh();

        $this->assertEquals($badge1->id, $user->current_badge_id);

        Event::assertDispatched(BadgeUnlocked::class, function ($event) use ($user, $badge1) {
            return $event->user->id === $user->id && $event->badge->id === $badge1->id;
        });
    }

    public function test_it_does_not_unlock_badge_if_conditions_not_met()
    {
        Event::fake();

        $user = User::factory()->create(['total_spent' => 100]);

        Badge::factory()->create([
            'level' => 1,
            'required_spent' => 500,
        ]);

        $user->update(['current_badge_id' => null]);

        $this->service->checkAndUnlockAchievements($user);

        $user->refresh();

        $this->assertNull($user->current_badge_id);

        Event::assertNotDispatched(BadgeUnlocked::class);
    }
}
