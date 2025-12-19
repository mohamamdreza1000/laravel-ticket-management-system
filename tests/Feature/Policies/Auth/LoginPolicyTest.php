<?php

namespace Tests\Feature\Policies\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class LoginPolicyTest extends TestCase
{
    public function testGuestCanPerform(): void
    {
        $this->post(route('login.perform'))->assertRedirect(route('home'))->assertSessionHasErrors();
    }

    public function testNormalUserCannotPerform(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('login.perform'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testGuestCanView(): void
    {
        $this->get(route('login.show'))->assertOk();
    }

    public function testNormalUserCannotView(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('login.show'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }
}
