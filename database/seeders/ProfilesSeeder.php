<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profiles;
use App\Models\User;

class ProfilesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        
        Profiles::create([
            'user_id' => $user->id,
            'description' => 'Saya adalah seorang pelajar yang menyukai musik',
            'profesional_vission' => 'Suka semua jenis musik',
            'mssion' => 'Mengembangkan bakat dan percaya diri',
            'location' => 'Jawa barat',
            'date_of_birth' => '2009-08-21'
        ]);
    }
}
