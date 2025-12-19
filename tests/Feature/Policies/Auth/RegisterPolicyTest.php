<?php

namespace Tests\Feature\Policies\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class RegisterPolicyTest extends TestCase
{
    public function testGuestCanPerform(): void
    {
        $this->post(route('register.perform'))->assertRedirect(route('home'))->assertSessionHasErrors();
    }

    public function testNormalUserCannotPerform(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('register.perform'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testGuestCanView(): void
    {
        $this->get(route('register.show'))->assertOk();
    }

    public function testNormalUserCannotView(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('register.show'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }
}
