<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Support\HtmlString;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new component instance.
     */
    public function __construct(protected string $token)
    {
    }

    /**
     * Generate the verification URL.
     */
    public function getPasswordResetUrl(object $notifiable): string
    {
        return route(
            'forgot-password.perform',
            [
                'token' =>  $this->token,
                'id'    =>  $notifiable->id,
            ]
        );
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
    public function toMail(object $notifiable): MailMessage
    {
        $rtlDivStart = '<div style="direction: rtl; text-align: right;">';
        $divEnd = '</div>';

        return (new MailMessage())
            ->subject(__('forgot_password'))
            ->greeting(new HtmlString($rtlDivStart . __('hello') . '!' . $divEnd))
            ->line(new HtmlString($rtlDivStart . __('to_reset_your_password_please_click_the_button_below') . $divEnd))
            ->action(__('reset_password'), $this->getPasswordResetUrl($notifiable))
            ->line(
                new HtmlString($rtlDivStart . __('if_the_request_was_not_made_by_you_no_action_is_required') . $divEnd)
            )
            ->salutation(new HtmlString($rtlDivStart . __('with_regards') . $divEnd));
    }
}
