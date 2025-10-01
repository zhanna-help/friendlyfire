<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'title' => $this->faker->sentence,
        'option_a' => 'Denis',
        'option_b' => 'Anna',
        'option_c' => 'Draw',
        'creator_id' => \App\Models\User::factory(),
        'status' => 'open',
        'winner' => null,
        'deadline' => now()->addDays(3),
        ];
    }
}
