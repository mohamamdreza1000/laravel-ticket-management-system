<?php

namespace Tests\Feature\Policies;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class UserPolicyTest extends TestCase
{
    public function testAdminUserCanViewAll(): void
    {
        $this->actingAs($this->adminUser)->get(route('users.index'))->assertOk();
    }

    public function testGuestUserCannotViewAll(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotViewAll(): void
    {
        $this->actingAs($this->normalUser)->get(route('users.index'))->assertForbidden();
    }

    public function testAdminUserCanView(): void
    {
        $this->actingAs($this->adminUser)->get(route('users.show', ['user' => $this->normalUser,]))->assertOk();
    }

    public function testGuestUserCannotView(): void
    {
        $this->get(route('users.show', ['user' => $this->normalUser,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCanView(): void
    {
        $this->actingAs($this->normalUser)->get(route('users.show', ['user' => $this->normalUser,]))->assertOk();
    }

    public function testOtherUserCannotView(): void
    {
        $this->actingAs($this->otherUser)->get(route('users.show', ['user' => $this->normalUser,]))->assertForbidden();
    }

    public function testOtherUserCannotViewAdmin(): void
    {
        // Admin profile has to be visible to the users.
        $this->actingAs($this->otherUser)->get(route('users.show', ['user' => $this->adminUser,]))->assertOk();
    }

    public function testAdminUserCanEdit(): void
    {
        $this->actingAs($this->adminUser)->get(route('users.edit', ['user' => $this->normalUser,]))->assertOk();
    }

    public function testGuestUserCannotEdit(): void
    {
        $this->get(route('users.edit', ['user' => $this->normalUser,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotEdit(): void
    {
        $this->actingAs($this->normalUser)->get(route('users.edit', ['user' => $this->normalUser,]))->assertForbidden();
    }

    public function testAdminUserCanUpdate(): void
    {
        $this->actingAs($this->adminUser)
            ->patch(route('users.update', ['user' => $this->normalUser,]))
            ->assertRedirect()
            ->assertSessionHasErrors();
    }

    public function testGuestUserCannotUpdate(): void
    {
        $this->patch(route('users.update', ['user' => $this->normalUser,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotUpdate(): void
    {
        $this->actingAs($this->normalUser)
            ->patch(route('users.update', ['user' => $this->normalUser,]))
            ->assertForbidden();
    }

    public function testAdminUserCanDelete(): void
    {
        $this->actingAs($this->adminUser)
            ->delete(route('users.destroy', ['user' => $this->normalUser,]))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testGuestUserCannotDelete(): void
    {
        $this->delete(route('users.destroy', ['user' => $this->normalUser,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCanDelete(): void
    {
        $this->actingAs($this->normalUser)
            ->delete(route('users.destroy', ['user' => $this->normalUser,]))
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();
    }

    public function testOtherUserCannotDelete(): void
    {
        $this->actingAs($this->otherUser)
            ->delete(route('users.destroy', ['user' => $this->normalUser,]))
            ->assertForbidden();
    }

    public function testAdminUserCanViewPosts(): void
    {
        $this->actingAs($this->adminUser)
            ->get(route('users.tickets.index', ['user' => $this->normalUser,]))
            ->assertOk();
    }

    public function testGuestUserCannotViewPosts(): void
    {
        $this->get(route('users.tickets.index', ['user' => $this->normalUser,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotViewPosts(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('users.tickets.index', ['user' => $this->normalUser,]))
            ->assertForbidden();
    }
}
