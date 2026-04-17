<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_title' => fake()->sentence(3),
            'project_type' => fake()->randomElement(['Web', 'Mobile']),
            'client_name' => fake()->name(),
            'role' => fake()->jobTitle(),
            'start_date' => fake()->date(),
            'end_date' => null,
            'is_ongoing' => true,
            'description' => fake()->paragraph(),
            'technologies' => fake()->randomElement([
                'Laravel, Bootstrap',
                'HTML, CSS',
                'PHP, MySQL'
            ]),
            'project_url' => fake()->url(),
            'github_url' => fake()->url(),
            'thumbnail' => 'default.jpg',
        ];
    }
}