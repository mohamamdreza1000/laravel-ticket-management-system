<?php

namespace Tests\Feature\Notifications;

use Tests\TestCase;
use App\Models\Ticket;
use App\Notifications\TicketClosedNotification;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Notification;

#[Group('notifications')]
class TicketClosedTest extends TestCase
{
    public function testTicketClosed(): void
    {
        $newTicket = Ticket::create(
            [
                'title'         =>  'test',
                'user_id'       =>  $this->otherUser->id,
                'category_id'   =>  $this->categories->get(0)->id,
            ]
        );
        $tickets = collect([$newTicket, $this->openTicket,]);

        foreach ($tickets as $ticket) {
            $ticket->update(['status' => 'closed',]);

            Notification::assertSentTo($ticket->user, TicketClosedNotification::class);
        }
    }
}
