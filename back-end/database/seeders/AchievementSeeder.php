<?php

namespace Database\Seeders;

use App\Enums\Achievement\Type;
use App\Models\Achievement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $achievements = [
            [
                'name' => 'JJC Unlocked!',
                'description' => 'Made your first purchase',
                'type' => Type::PURCHASE_COUNT->value,
                'required_value' => 1
            ],
            [
                'name' => 'Baller',
                'description' => 'Spent over ₦100,000',
                'type' => Type::TOTAL_SPENT->value,
                'required_value' => 100_000
            ],

            [
                'name' => 'Odogwu Paranran',
                'description' => 'Spent over ₦1,000,000',
                'type' => Type::TOTAL_SPENT->value,
                'required_value' => 1_000_100
            ],
            [
                'name' => 'Shopping Enthusiast',
                'description' => 'Made 10 purchases',
                'type' => Type::PURCHASE_COUNT->value,
                'required_value' => 10
            ],
            [
                'name' => 'High Roller',
                'description' => 'Single purchase over ₦25,000',
                'type' => Type::TOTAL_SPENT_IN_SINGLE_PURCHASE->value,
                'required_value' => 25000
            ],
            [
                'name' => 'High Roller',
                'description' => 'Single purchase over ₦25,000',
                'type' => Type::TOTAL_SPENT_IN_SINGLE_PURCHASE->value,
                'required_value' => 25000
            ]
        ];

        foreach ($achievements as $achievement) {
            Achievement::create($achievement);
        }
    }
}
