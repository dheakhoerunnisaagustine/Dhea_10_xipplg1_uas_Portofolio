<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Dhea',
            'username' => 'dhea',
            'email' => 'dhea@gmail.com',
            'password' => Hash::make('12345678'),
            'photo_profile' => 'null',
            'short_bio' => 'Student'
        ]);
    }
}
