<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\User;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            Project::create([
                'user_id' => $user->id,
                'project_title' => 'Website Portfolio',
                'project_type' => 'Web',
                'client_name' => 'Personal',
                'role' => 'Developer',
                'start_date' => '2025-01-01',
                'end_date' => null,
                'is_ongoing' => true,
                'description' => 'Website portfolio menggunakan Laravel',
                'technologies' => 'Laravel, Bootstrap',
                'project_url' => '#',
                'github_url' => '#',
                'thumbnail' => 'default.jpg',
            ]);
        }
    }
}