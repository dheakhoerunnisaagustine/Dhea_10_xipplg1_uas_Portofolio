<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;
use App\Models\User;

class SkillsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        Skill::create([
            'user_id' => $user->id,
            'skill_name' => 'singing',
            'proficiency_level' => 'Advanced',
            'category' => 'Art'
        ]);

        Skill::create([
            'user_id' => $user->id,
            'skill_name' => 'Public speaking',
            'proficiency_level' => 'intermediate',
            'category' => 'Soft skill'
        ]);
    }
}
