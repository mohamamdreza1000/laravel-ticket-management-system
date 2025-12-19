<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title'         =>  mb_substr(fake()->words(rand(25, 40), true), 0, 255),
            'status'        =>  fake()->randomElement(['open', 'in_progress', 'closed',]),
            'user_id'       =>  User::inRandomOrder()->first(),
            'category_id'   =>  Category::inRandomOrder()->first(),
        ];
    }
}
