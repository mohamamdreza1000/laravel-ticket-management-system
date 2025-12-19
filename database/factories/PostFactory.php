<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'content'       =>  fake()->paragraph(),
            'user_id'       =>  User::inRandomOrder()->first(),
            'ticket_id'     =>  Ticket::inRandomOrder()->first(),
        ];
    }
}
