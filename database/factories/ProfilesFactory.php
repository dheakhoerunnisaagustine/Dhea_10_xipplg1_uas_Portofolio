<?php

namespace Database\Factories;

use App\Models\Profiles;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profiles>
 */
class ProfilesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // otomatis relasi
            'description' => fake()->paragraph(),
            'professional_vision' => fake()->sentence(),
            'mission' => fake()->sentence(),
            'location' => fake()->city(),
            'date_of_birth' => fake()->date(),
        ];
    }
}
