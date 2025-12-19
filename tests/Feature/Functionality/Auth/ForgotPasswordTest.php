<?php

namespace Tests\Feature\Functionality\Auth;

use Tests\TestCase;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Notification;

class ForgotPasswordTest extends TestCase
{
    public function testForgotPassword(): void
    {
        $testPassword = fn () => auth()->guard()->attempt(
            ['email' => $this->normalUser->email, 'password' => '1234qweR#',]
        );

        $this->assertFalse($testPassword());
        $this->post(route('forgot-password.send'), ['email' => $this->normalUser->email,])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $notification = Notification::sent(
            User::where('email', $this->normalUser->email)->first(),
            ResetPasswordNotification::class
        )->first();

        $this->get($notification->getPasswordResetUrl($this->normalUser))->assertRedirect();
        $this->assertTrue($testPassword());
    }
}
