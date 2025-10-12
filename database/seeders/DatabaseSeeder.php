<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Bet;
use Illuminate\Support\Facades\Hash;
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
        'name' => 'Admin',
        'email' => 'admin@admin.com',
        'password' => Hash::make('password'),
        'coins' => 50,
        ]);

        EventFactory::new()
            ->count(5)
            ->has(Bet::factory()->count(3))
            ->create();
    }
}
