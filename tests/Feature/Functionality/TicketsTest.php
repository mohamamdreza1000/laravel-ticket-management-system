<?php

namespace Tests\Feature\Functionality;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('functionality')]
class TicketsTest extends TestCase
{
    public function testCreateATicket(): void
    {
        $title = 'این یک تست مفید است.';
        $content = 'رنگ نارنجی نماد انرژی، گرما و شادابی است.';
        $categoryId = $this->categories->random()->id;

        $this->actingAs($this->normalUser)
            ->post(
                route('tickets.store'),
                compact('title', 'content') + ['category_id' => $categoryId,]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        foreach (
            [
                'tickets'   =>  compact('title') + ['category_id' => $categoryId],
                'posts'     =>  compact('content'),
            ] as $key => $value
        ) {
            $this->assertDatabaseHas($key, $value);
        }

        foreach ([route('tickets.index'), route('users.tickets.index', ['user' => $this->normalUser,])] as $route) {
            $this->actingAs($this->adminUser)->get($route)->assertSee($title);
        }
    }

    public function testUpdateATicket(): void
    {
        $title = 'این به روزرسانی تیکت قطعاً بهینه است.';
        $status = ['open', 'in_progress', 'closed',][rand(0, 2)];
        $categoryId = $this->categories->random()->id;

        $this->actingAs($this->adminUser)
            ->patch(
                route('tickets.update', ['ticket' => [$this->openTicket, $this->closedTicket,][rand(0, 1)]]),
                compact('title') + [
                    'status'        =>  $status,
                    'category_id'   =>  $categoryId,
                ]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tickets', compact('title', 'status') + ['category_id' => $categoryId]);

        foreach ([route('tickets.index'), route('users.tickets.index', ['user' => $this->normalUser,])] as $route) {
            $this->actingAs($this->adminUser)->get($route)->assertSee($title);
        }
    }

    public function testDeleteATicket(): void
    {
        $item = [$this->openTicket, $this->closedTicket][rand(0, 1)];

        $this->actingAs($this->adminUser)->delete(route('tickets.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('tickets', ['title' => $item->title,]);
        $this->get(route('tickets.show', ['ticket' => $item,]))->assertNotFound();

        foreach ([route('tickets.index'), route('users.tickets.index', ['user' => $this->normalUser,])] as $route) {
            $this->actingAs($this->adminUser)->get($route)->assertDontSee($item->title);
        }
    }
}
