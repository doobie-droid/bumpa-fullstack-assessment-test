<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $badges = [
            [
                'name' => 'Bronze Member',
                'description' => 'Welcome to our loyalty program!',
                'level' => 1,
                'required_spent' => 0,
                'icon' => '🥉'
            ],
            [
                'name' => 'Silver Member',
                'description' => 'You\'re getting the hang of this!',
                'level' => 2,
                'required_spent' => 100_000,
                'icon' => '🥈'
            ],
            [
                'name' => 'Gold Member',
                'description' => 'You\'re a valued customer!',
                'level' => 3,
                'required_spent' => 500_000,
                'icon' => '🥇'
            ],
            [
                'name' => 'Platinum Member',
                'description' => 'Elite status achieved!',
                'level' => 4,
                'required_spent' => 1_000_000,
                'icon' => '💎'
            ],
            [
                'name' => 'Diamond Member',
                'description' => 'The greatest ever!',
                'level' => 5,
                'required_spent' => 1_000_000,
                'icon' => '💎💎'
            ]
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }
    }
}
