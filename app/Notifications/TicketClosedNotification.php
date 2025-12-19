<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Support\HtmlString;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class TicketClosedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new component instance.
     */
    public function __construct(protected Ticket $ticket)
    {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(): array
    {
        return ['mail',];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(): MailMessage
    {
        $rtlDivStart = '<div style="direction: rtl; text-align: right;">';
        $divEnd = '</div>';

        return (new MailMessage())
            ->subject(__('ticket_has_been_closed'))
            ->greeting(new HtmlString($rtlDivStart . __('hello') . '!' . $divEnd))
            ->line(new HtmlString($rtlDivStart . __('your_tickets_status_has_been_changed_to_closed') . $divEnd))
            ->line(new HtmlString($rtlDivStart . __('title') . ': ' . $this->ticket->title . $divEnd))
            ->salutation(new HtmlString($rtlDivStart . __('with_regards') . $divEnd));
    }
}
