<?php

namespace Database\Factories;

use App\Models\About;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<About>
 */
class ExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'position_title' => fake()->jobTitle(),
            'organization_name' => fake()->company(),
            'start_date' => fake()->date(),
            'end_date' => fake()->optional()->date(),
            'is_current' => fake()->boolean(),
            'description' => fake()->paragraph(),
        ];
    }
}
