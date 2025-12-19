<?php

namespace Tests\Feature\Functionality;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('functionality')]
class UsersTest extends TestCase
{
    public function testUpdateAUser(): void
    {
        $fullName = 'زیبا موحدی';

        $this->actingAs($this->adminUser)
            ->patch(route('users.update', ['user' => $this->normalUser,]), ['full_name' => $fullName, 'is_admin' => 1,])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['full_name' => $fullName, 'is_admin' => 1,]);

        foreach ([route('users.index'), route('users.show', ['user' => $this->normalUser,])] as $route) {
            $this->actingAs($this->adminUser)->get($route)->assertSee($fullName);
        }
    }

    public function testDeleteAUser(): void
    {
        $item = $this->normalUser;

        $this->actingAs($this->adminUser)->delete(route('users.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('users', ['full_name' => $item->full_name,]);
        $this->get(route('users.show', ['user' => $item,]))->assertNotFound();

        $this->actingAs($this->adminUser)->get(route('users.index'))->assertDontSee($item->full_name);
    }
}
