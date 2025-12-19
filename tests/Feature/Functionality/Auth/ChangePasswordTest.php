<?php

namespace Tests\Feature\Functionality\Auth;

use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    public function testChangePassword(): void
    {
        $oldPassword = '1899qweR#';
        $newPassword = '1485qweR#';

        $this->actingAs($this->normalUser)
            ->post(
                route('change-password.perform'),
                [
                    'current_password'      =>  $oldPassword,
                    'password'              =>  $newPassword,
                    'password_confirmation' =>  $newPassword,
                ]
            )
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertFalse(
            auth()->guard()->attempt(['email' => $this->normalUser->email, 'password' => $oldPassword,])
        );
        $this->assertTrue(auth()->guard()->attempt(['email' => $this->normalUser->email, 'password' => $newPassword,]));
    }
}
