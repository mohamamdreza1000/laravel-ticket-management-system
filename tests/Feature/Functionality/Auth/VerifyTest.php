<?php

namespace Tests\Feature\Functionality\Auth;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Notification;
use App\Notifications\VerifyEmailNotification;

class VerifyTest extends TestCase
{
    public function testVerify(): void
    {
        $user = User::create(
            ['email' => 'thishandsomedude@gmail.ca', 'password' => '1234qweR#', 'full_name' => 'صمد ارغوانی',]
        );

        $this->assertFalse($user->hasVerifiedEmail() === true);
        event(new Registered($user));

        $notification = Notification::sent($user, VerifyEmailNotification::class)->first();

        $this->get($notification->getVerificationUrl($user))->assertRedirect();
        $user->refresh();
        $this->assertTrue($user->hasVerifiedEmail() === true);
    }
}
