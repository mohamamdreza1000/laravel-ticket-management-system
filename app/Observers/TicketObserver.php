<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Ticket;
use App\Notifications\TicketClosedNotification;
use App\Notifications\TicketCreatedNotification;

class TicketObserver
{
    /**
     * Handle the Ticket "created" event.
     */
    public function created(Ticket $ticket): void
    {
        $notifiableUsers = User::where('is_admin', 1)->get();

        foreach ($notifiableUsers as $user) {
            $user->notify(new TicketCreatedNotification($ticket));
        }
    }

    /**
     * Handle the Ticket "updating" event.
     */
    public function updating(Ticket $ticket): void
    {
        if ($ticket->getOriginal('status') !== $ticket->status && $ticket->status === 'closed') {
            $ticket->user->notify(new TicketClosedNotification($ticket));
        }
    }
}
