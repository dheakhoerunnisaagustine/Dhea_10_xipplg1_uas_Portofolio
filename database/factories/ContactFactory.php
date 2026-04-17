<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        $type = fake()->randomElement([
            'Email',
            'WhatsApp',
            'GitHub'
        ]);

        return [
            'user_id' => User::factory(),

            'contact_type' => $type,

            'contact_value' => match ($type) {
                'Email' => fake()->safeEmail(),
                'WhatsApp' => fake()->phoneNumber(),
                'GitHub' => 'https://github.com/' . fake()->userName(),
            },

            'is_public' => true,
        ];
    }
}