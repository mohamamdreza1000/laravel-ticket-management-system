<?php

namespace Tests\Feature\Policies\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class ForgotPasswordPolicyTest extends TestCase
{
    public function testGuestCanSend(): void
    {
        $this->post(route('forgot-password.send'))->assertRedirect(route('home'))->assertSessionHasErrors();
    }

    public function testNormalUserCannotSend(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('forgot-password.send'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testGuestCanPerform(): void
    {
        $this->get(route('forgot-password.perform', ['id' => $this->normalUser->id, 'token' => 'test',]))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testNormalUserCannotPerform(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('forgot-password.perform', ['id' => $this->normalUser->id, 'token' => 'test',]))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testGuestCanView(): void
    {
        $this->get(route('forgot-password.show'))->assertOk();
    }

    public function testNormalUserCannotView(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('forgot-password.show'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }
}
