<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Support\HtmlString;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class TicketCreatedNotification extends Notification implements ShouldQueue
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
            ->subject(__('new_ticket'))
            ->greeting(new HtmlString($rtlDivStart . __('hello') . '!' . $divEnd))
            ->line(new HtmlString($rtlDivStart . __('new_ticket_has_been_added_to_website') . $divEnd))
            ->line(new HtmlString($rtlDivStart . __('title') . ': ' . $this->ticket->title . $divEnd))
            ->line(new HtmlString($rtlDivStart . __('category') . ': ' . $this->ticket->category->title . $divEnd))
            ->action(__('new_ticket'), route('tickets.show', $this->ticket))
            ->salutation(new HtmlString($rtlDivStart . __('with_regards') . $divEnd));
    }
}
