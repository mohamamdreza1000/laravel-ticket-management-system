<?php

namespace Tests\Feature\Policies;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class PostPolicyTest extends TestCase
{
    public function testAdminUserCanEdit(): void
    {
        $this->actingAs($this->adminUser)
            ->get(route('posts.edit', ['post' => $this->openTicketFirstPost,]))
            ->assertOk();
    }

    public function testGuestUserCannotEdit(): void
    {
        $this->get(route('posts.edit', ['post' => $this->openTicketFirstPost,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCanEdit(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('posts.edit', ['post' => $this->openTicketFirstPost,]))
            ->assertOk();
    }

    public function testOtherUserCannotEdit(): void
    {
        $this->actingAs($this->otherUser)
            ->get(route('posts.edit', ['post' => $this->openTicketFirstPost,]))
            ->assertForbidden();
    }

    public function testNormalUserCannotUpdateClosedTicketPost(): void
    {
        // No updating in closed tickets.
        $this->actingAs($this->normalUser)
            ->patch(route('posts.update', ['post' => $this->closedTicketFirstPost,]))
            ->assertForbidden();
    }

    public function testAdminUserCanUpdate(): void
    {
        $this->actingAs($this->adminUser)
            ->patch(route('posts.update', ['post' => $this->openTicketFirstPost,]))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testGuestUserCannotUpdate(): void
    {
        $this->patch(route('posts.update', ['post' => $this->openTicketFirstPost,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCanUpdate(): void
    {
        $this->actingAs($this->normalUser)
            ->patch(route('posts.update', ['post' => $this->openTicketFirstPost,]))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testOtherUserCannotUpdate(): void
    {
        $this->actingAs($this->otherUser)
            ->patch(route('posts.update', ['post' => $this->openTicketFirstPost,]))
            ->assertForbidden();
    }

    public function testNormalUserCannotDestroyFirstPost(): void
    {
        // The first post of every ticket must not be deletable.
        $this->actingAs($this->normalUser)
            ->delete(route('posts.destroy', ['post' => $this->openTicketFirstPost,]))
            ->assertForbidden();
    }

    public function testAdminUserCanDelete(): void
    {
        $this->actingAs($this->adminUser)
            ->delete(route('posts.destroy', ['post' => $this->openTicketSecondPost,]))
            ->assertRedirect(route('tickets.show', $this->openTicketFirstPost->ticket))
            ->assertSessionHasNoErrors();
    }

    public function testGuestUserCannotDelete(): void
    {
        $this->delete(route('posts.destroy', ['post' => $this->openTicketSecondPost,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCanDelete(): void
    {
        $this->actingAs($this->normalUser)
            ->delete(route('posts.destroy', ['post' => $this->openTicketSecondPost,]))
            ->assertRedirect(route('tickets.show', $this->openTicketFirstPost->ticket))
            ->assertSessionHasNoErrors();
    }

    public function testOtherUserCannotDelete(): void
    {
        $this->actingAs($this->otherUser)
            ->delete(route('posts.destroy', ['post' => $this->openTicketSecondPost,]))
            ->assertForbidden();
    }

    public function testAdminUserCanStore(): void
    {
        $this->actingAs($this->adminUser)
            ->post(route('posts.store', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testGuestUserCannotStore(): void
    {
        $this->post(route('posts.store', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCanStore(): void
    {
        $this->actingAs($this->normalUser)
            ->post(route('posts.store', ['ticket' => $this->openTicket,]))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors();
    }

    public function testOtherUserCannotStore(): void
    {
        $this->actingAs($this->otherUser)
            ->post(route('posts.store', ['ticket' => $this->openTicket,]))
            ->assertForbidden();
    }
}
