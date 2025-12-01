<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@gamestore.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Create regular user
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@gamestore.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);

        // Seed games
        $this->call(GameSeeder::class);
    }
}