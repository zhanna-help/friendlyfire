<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Bet;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Database\Factories\EventFactory;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test' . Str::random(5) . '@example.com',
        ]);
        EventFactory::new()
            ->count(5)
            ->has(Bet::factory()->count(3))
            ->create();
    }
}
