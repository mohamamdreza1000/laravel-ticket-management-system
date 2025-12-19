<?php

namespace Tests\Feature\Notifications;

use App\Notifications\ResetPasswordNotification;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Notification;

#[Group('notifications')]
class ResetPasswordTest extends TestCase
{
    public function testResetPasswordTest(): void
    {
        $this->post(route('forgot-password.send'), ['email' => $this->normalUser->email,])->assertRedirect();

        Notification::assertSentTo($this->normalUser, ResetPasswordNotification::class);
    }
}
