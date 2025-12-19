<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\URL;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;


    /**
     * Generate the verification URL.
     */
    public function getVerificationUrl(object $notifiable): string
    {
        return URL::signedRoute(
            'verify.perform',
            [
                'id'    =>  $notifiable->getKey(),
                'hash'  =>  sha1($notifiable->getEmailForVerification()),
            ],
            Carbon::now()->addMinutes(60)
        );
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $rtlDivStart = '<div style="direction: rtl; text-align: right;">';
        $divEnd = '</div>';

        return (new MailMessage())
            ->subject(__('email_address_verification'))
            ->greeting(new HtmlString($rtlDivStart . __('hello') . '!' . $divEnd))
            ->line(
                new HtmlString($rtlDivStart . __('to_activate_your_account_please_click_the_button_below') . $divEnd)
            )
            ->action(__('email_address_verification'), $this->getVerificationUrl($notifiable))
            ->line(
                new HtmlString(
                    $rtlDivStart . __('if_this_account_was_not_created_by_you_no_action_is_required') . $divEnd
                )
            )
            ->salutation(new HtmlString($rtlDivStart . __('with_regards') . $divEnd));
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(): array
    {
        return ['mail',];
    }
}
