<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PurchaseControllerTest extends TestCase
{
    public function test_it_returns_paginated_purchases()
    {
        $user = User::factory()->create();
        Purchase::factory()->for($user)->count(30)->create();

        Sanctum::actingAs($user);
        $response = $this->getJson(route('purchase.index'));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'links',
                'current_page',
            ]);

        $this->assertCount(15, $response->json('data'));
    }

    public function test_it_simulates_purchase_for_authenticated_user()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson(route('purchase.create'));

        $response->assertOk();

        $this->assertDatabaseHas('purchases', [
            'user_id' => $user->id,
        ]);
    }
}
