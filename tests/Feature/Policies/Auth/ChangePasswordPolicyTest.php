<?php

namespace Tests\Feature\Policies\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class ChangePasswordPolicyTest extends TestCase
{
    public function testGuestCannotPerform(): void
    {
        $this->post(route('change-password.perform'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCanPerform(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('change-password.perform'))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testGuestCannotView(): void
    {
        $this->get(route('change-password.show'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCanView(): void
    {
        $this->actingAs($this->normalUser)->get(route('change-password.show'))->assertOk();
    }
}
