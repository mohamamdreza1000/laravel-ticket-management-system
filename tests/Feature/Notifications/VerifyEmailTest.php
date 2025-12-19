<?php

namespace Tests\Feature\Notifications;

use Tests\TestCase;
use App\Models\User;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Notification;
use App\Notifications\VerifyEmailNotification;

#[Group('notifications')]
class VerifyEmailTest extends TestCase
{
    public function testVerifyEmailRegisterTest(): void
    {
        $email = 'thisnewuser@gmail.com';

        $this->post(
            route('register.perform'),
            [
                'email'                 =>  $email,
                'full_name'             =>  'محمدرضا منعمی',
                'password'              =>  '1234qweR#',
                'password_confirmation' =>  '1234qweR#',
            ]
        )->assertRedirect();

        Notification::assertSentTo(User::where('email', $email)->first(), VerifyEmailNotification::class);
    }

    public function testVerifyEmailResendTest(): void
    {
        $this->withSession(['unverified_user_id' => $this->unverifiedUser->id,])
            ->post(route('verify.resend'))
            ->assertRedirect();

        Notification::assertSentTo(
            User::where('email', $this->unverifiedUser->email)->first(),
            VerifyEmailNotification::class
        );
    }
}
