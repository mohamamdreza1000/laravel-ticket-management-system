<?php

namespace Tests\Feature\Notifications;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ticket;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TicketCreatedNotification;

#[Group('notifications')]
class TicketCreatedTest extends TestCase
{
    public function testTicketCreated(): void
    {
        $admins = User::factory(3)->create(['is_admin' => 1,]);
        $admins = $admins->push($this->adminUser);

        Ticket::create(
            [
                'title'         =>  'test',
                'user_id'       =>  $this->normalUser->id,
                'category_id'   =>  $this->categories->get(0)->id,
            ]
        );
        Notification::assertSentTo($admins, TicketCreatedNotification::class);
    }
}
