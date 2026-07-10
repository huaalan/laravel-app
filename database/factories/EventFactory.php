<?php

namespace Database\Factories;

use Nnjeim\World\Models\City;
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
				$city = City::inRandomOrder()->first();
				$state = $city->state;
				$country = $city->country;
        return [
					'name' => fake()->sentence(),
					'start' => fake()->dateTime(),
					'end' => fake()->dateTime(),
					'location_name' => fake()->optional()->company(),
					'street_address' => fake()->streetAddress(),
					'city_id' => $city->id,
					'state_id' => $state->id,
					'country_id' => $country->id,
					'owner_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
