<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use App\Models\User;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        Contact::create([
            'user_id' => $user->id,
            'contact_type' => 'Email',
            'contact_value' => 'admin@gmail.com',
            'is_public' => true,
        ]);

        Contact::create([
            'user_id' => $user->id,
            'contact_type' => 'WhatsApp',
            'contact_value' => '081234567890',
            'is_public' => true,
        ]);

        Contact::create([
            'user_id' => $user->id,
            'contact_type' => 'GitHub',
            'contact_value' => 'https://github.com/dhea',
            'is_public' => true,
        ]);
    }
}