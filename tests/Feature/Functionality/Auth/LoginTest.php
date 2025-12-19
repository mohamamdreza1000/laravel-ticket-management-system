<?php

namespace Tests\Feature\Functionality\Auth;

use Tests\TestCase;

class LoginTest extends TestCase
{
    public function testLogin(): void
    {
        $this->post(route('login.perform', ['email' => $this->normalUser->email, 'password' => '1899qweR#',]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertTrue(auth()->guard()->id() === $this->normalUser->id);
    }

    public function testLogout(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('logout.perform'))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertTrue(auth()->guard()->id() === null);
    }
}
