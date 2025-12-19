<?php

namespace Tests\Feature\Policies\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class LogoutPolicyTest extends TestCase
{
    public function testGuestCannotPerform(): void
    {
        $this->post(route('logout.perform'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCanPerform(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('logout.perform'))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }
}
