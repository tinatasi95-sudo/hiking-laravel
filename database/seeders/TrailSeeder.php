<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trail;

class TrailSeeder extends Seeder
{
    public function run(): void
    {
        $trails = [
            [
                'name' => '大坑1號步道',
                'location' => '台中市北屯區',
                'difficulty' => '簡單',
                'duration' => '1小時',
                'distance' => 1.5,
                'elevation' => 300,
                'description' => '適合全家同遊的輕鬆步道。',
            ],
            [
                'name' => '大坑4號步道',
                'location' => '台中市北屯區',
                'difficulty' => '中等',
                'duration' => '2小時',
                'distance' => 2.8,
                'elevation' => 550,
                'description' => '景觀優美，可俯瞰台中市區。',
            ],
            [
                'name' => '大坑9號步道',
                'location' => '台中市北屯區',
                'difficulty' => '困難',
                'duration' => '3小時',
                'distance' => 4.2,
                'elevation' => 850,
                'description' => '挑戰性高，需有登山經驗。',
            ],
        ];

        foreach ($trails as $trail) {
            Trail::create($trail);
        }
    }
}