<?php

namespace Database\Factories;

use App\Models\User;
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
					'name' => fake()->sentence(),
					'start' => fake()->dateTime(),
					'end' => fake()->dateTime(),
					'location_name' => fake()->optional()->company(),
					'street_address' => fake()->streetAddress(),
					'owner_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
