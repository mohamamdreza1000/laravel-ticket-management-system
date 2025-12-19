<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create(
            [
                'email'     =>  'mohammadreza1000@gmail.com',
                'password'  =>  '1234qweR#',
                'is_admin'  =>  true,
            ]
        );
        User::factory(30)->create();
        Category::factory(5)->create();

        $tickets = Ticket::factory(100)->create();

        $lastKey = $tickets->last();

        foreach ($tickets as $ticket) {
            $count = null;

            if ($ticket === $lastKey) {
                $count = 100;
            }

            Post::factory($count)->create(
                [
                    'ticket_id' =>  $ticket->id,
                    'user_id'   =>  $ticket->user->id,
                ]
            );
        }
    }
}
