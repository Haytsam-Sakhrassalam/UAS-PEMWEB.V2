<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Crypt;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        $plainPassword = 'password123';

        return [
            'email' => $this->faker->unique()->safeEmail(),
            'hashed_password' => Crypt::encryptString($plainPassword),
            'created_at' => now(),
            'reset_token' => null,
        ];
    }
}
