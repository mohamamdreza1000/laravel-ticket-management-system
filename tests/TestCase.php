<?php

namespace Tests;

use App\Models\Post;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Collection $categories;
    protected Category $category;
    protected Ticket $closedTicket;
    protected Post $closedTicketFirstPost;
    protected Post $closedTicketSecondPost;
    protected User $normalUser;
    protected Ticket $openTicket;
    protected Post $openTicketFirstPost;
    protected Post $openTicketSecondPost;
    protected User $otherUser;
    protected User $unverifiedUser;

    protected function setUp(): void
    {
        parent::setUp();

        // I wanna make sure each test a new clear session.
        auth()->guard()->logout();
        session()->flush();

        if (str_contains(static::class, 'Tests\\Unit\\') === true) {
            // Nothing should happen in unit tests but only a few fake inputs for validation tests.
            $this->category = Category::factory()->create();
            $this->normalUser = User::factory()->create(['email' => 'test@example.com', 'password' => '1234qweR#',]);
            $this->openTicket = Ticket::factory()->create();

            return;
        }

        $this->adminUser = User::factory()->create(['is_admin' => 1,]);

        foreach (['normalUser', 'otherUser', 'unverifiedUser',] as $user) {
            $data = ['is_admin' => 0, 'password' => '1899qweR#',];

            if ($user === 'unverifiedUser') {
                $data['email_verified_at'] = null;
            }

            $this->{$user} = User::factory()->create($data);
        }

        $this->categories = Category::factory(5)->create();

        foreach (['openTicket', 'closedTicket',] as $ticket) {
            $status = 'open';

            if ($ticket === 'closedTicket') {
                $status = 'closed';
            }

            $this->{$ticket} = Ticket::factory()->create(
                [
                    'status'    =>  $status,
                    'user_id'   =>  $this->normalUser->id,
                ]
            );

            foreach (['firstPost', 'secondPost',] as $post) {
                $this->{$ticket . ucfirst($post)} = Post::factory()->create(
                    [
                        'user_id'   =>  $this->normalUser->id,
                        'ticket_id' =>  $this->{$ticket}->id,
                    ]
                );
            }
        }

        Notification::fake();
    }
}
