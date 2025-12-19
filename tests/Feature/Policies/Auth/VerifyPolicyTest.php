<?php

namespace Tests\Feature\Policies\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class VerifyPolicyTest extends TestCase
{
    public function testGuestCanResend(): void
    {
        $this->withSession(['unverified_user_id' => $this->normalUser->id,])
            ->post(route('verify.resend'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotResend(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('verify.resend'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testGuestCanPerform(): void
    {
        // Forbidden means we get into invalid signature
        $this->get(route('verify.perform', ['id' => $this->unverifiedUser->id, 'hash' => 'test',]))->assertForbidden();
    }

    public function testNormalUserCannotPerform(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('verify.perform', ['id' => $this->unverifiedUser->id, 'hash' => 'test',]))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }
}
