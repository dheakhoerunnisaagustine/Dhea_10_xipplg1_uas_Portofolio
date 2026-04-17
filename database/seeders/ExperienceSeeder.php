<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;
use App\Models\User;

class ExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        Experience::create([
            'user_id' => $user->id,
            'position_title' => 'singer',
            'organization_name' => 'PMR',
            'start_date' => '2024-01-02',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Menjadi anggota PMR sejak tahun 2024, saya aktif'
        ]);
    }
}
