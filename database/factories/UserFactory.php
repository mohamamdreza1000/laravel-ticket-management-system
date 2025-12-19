<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'email'             =>  fake()->unique()->safeEmail(),
            'full_name'         =>  fake()->name(),
            'email_verified_at' =>  now(),
            'password'          =>  Str::random(8),
            'is_admin'          =>  false,
        ];
    }
}
