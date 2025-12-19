<?php

namespace Tests\Feature\Policies;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class TicketPolicyTest extends TestCase
{
    public function testAdminUserCanCreate(): void
    {
        $this->actingAs($this->adminUser)->get(route('tickets.create'))->assertOk();
    }

    public function testGuestUserCannotCreate(): void
    {
        $this->get(route('tickets.create'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCanCreate(): void
    {
        $this->actingAs($this->normalUser)->get(route('tickets.create'))->assertOk();
    }

    public function testAdminUserCanStore(): void
    {
        $this->actingAs($this->adminUser)
            ->post(route('tickets.store'))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testGuestUserCannotStore(): void
    {
        $this->post(route('tickets.store'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCanStore(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('tickets.store'))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testAdminUserCanViewAll(): void
    {
        $this->actingAs($this->adminUser)->get(route('tickets.index'))->assertOk();
    }

    public function testGuestUserCannotViewAll(): void
    {
        $this->get(route('tickets.index'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotViewAll(): void
    {
        $this->actingAs($this->normalUser)->get(route('tickets.index'))->assertForbidden();
    }

    public function testAdminUserCanView(): void
    {
        $this->actingAs($this->adminUser)->get(route('tickets.show', ['ticket' => $this->openTicket,]))->assertOk();
    }

    public function testGuestUserCannotView(): void
    {
        $this->get(route('tickets.show', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCanView(): void
    {
        $this->actingAs($this->normalUser)->get(route('tickets.show', ['ticket' => $this->openTicket,]))->assertOk();
    }

    public function testOtherUserCannotView(): void
    {
        $this->actingAs($this->otherUser)
            ->get(route('tickets.show', ['ticket' => $this->openTicket,]))
            ->assertForbidden();
    }

    public function testAdminUserCanEdit(): void
    {
        $this->actingAs($this->adminUser)->get(route('tickets.edit', ['ticket' => $this->openTicket,]))->assertOk();
    }

    public function testGuestUserCannotEdit(): void
    {
        $this->get(route('tickets.edit', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotEdit(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('tickets.edit', ['ticket' => $this->openTicket,]))
            ->assertForbidden();
    }

    public function testAdminUserCanUpdate(): void
    {
        $this->actingAs($this->adminUser)
            ->patch(route('tickets.update', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testGuestUserCannotUpdate(): void
    {
        $this->patch(route('tickets.update', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotUpdate(): void
    {
        $this->actingAs($this->normalUser)
            ->patch(route('tickets.update', ['ticket' => $this->openTicket,]))
            ->assertForbidden();
    }

    public function testAdminUserCanDelete(): void
    {
        $this->actingAs($this->adminUser)
            ->delete(route('tickets.destroy', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('tickets.index'))
            ->assertSessionHasNoErrors();
    }

    public function testGuestUserCannotDelete(): void
    {
        $this->delete(route('tickets.destroy', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotDelete(): void
    {
        $this->actingAs($this->normalUser)
            ->delete(route('tickets.destroy', ['ticket' => $this->openTicket,]))
            ->assertForbidden();
    }
}
