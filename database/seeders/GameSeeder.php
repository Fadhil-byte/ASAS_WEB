<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name' => 'Cyberpunk 2077',
                'genre' => 'RPG, Action',
                'developer' => 'CD Projekt Red',
                'description' => 'Cyberpunk 2077 is an open-world, action-adventure RPG set in the megalopolis of Night City, where you play as a cyberpunk mercenary wrapped up in a do-or-die fight for survival.',
                'price' => 59.99,
                'youtube_trailer' => 'https://www.youtube.com/watch?v=8X2kIfS6fb8'
            ],
            [
                'name' => 'The Witcher 3: Wild Hunt',
                'genre' => 'RPG, Adventure',
                'developer' => 'CD Projekt Red',
                'description' => 'The Witcher: Wild Hunt is a story-driven open world RPG set in a visually stunning fantasy universe full of meaningful choices and impactful consequences.',
                'price' => 39.99,
                'youtube_trailer' => 'https://www.youtube.com/watch?v=c0i88t0Kacs'
            ],
            [
                'name' => 'Red Dead Redemption 2',
                'genre' => 'Action, Adventure',
                'developer' => 'Rockstar Games',
                'description' => 'America, 1899. The end of the wild west era has begun. After a robbery goes badly wrong in the western town of Blackwater, Arthur Morgan and the Van der Linde gang are forced to flee.',
                'price' => 49.99,
                'youtube_trailer' => 'https://www.youtube.com/watch?v=gmA6MrX81z4'
            ],
            [
                'name' => 'Elden Ring',
                'genre' => 'RPG, Souls-like',
                'developer' => 'FromSoftware',
                'description' => 'THE NEW FANTASY ACTION RPG. Rise, Tarnished, and be guided by grace to brandish the power of the Elden Ring and become an Elden Lord in the Lands Between.',
                'price' => 59.99,
                'youtube_trailer' => 'https://www.youtube.com/watch?v=AKXiKBnzpBQ'
            ],
            [
                'name' => 'Counter-Strike 2',
                'genre' => 'FPS, Action',
                'developer' => 'Valve',
                'description' => 'For over two decades, Counter-Strike has offered an elite competitive experience, one shaped by millions of players from across the globe.',
                'price' => 0.00,
                'youtube_trailer' => 'https://www.youtube.com/watch?v=5b5cbE1A038'
            ],
            [
                'name' => 'Dota 2',
                'genre' => 'MOBA, Strategy',
                'developer' => 'Valve',
                'description' => 'Every day, millions of players worldwide enter the battle as one of over a hundred Dota Heroes in a 5v5 team clash.',
                'price' => 0.00,
                'youtube_trailer' => 'https://www.youtube.com/watch?v=-cSFPIwMEq4'
            ]
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}