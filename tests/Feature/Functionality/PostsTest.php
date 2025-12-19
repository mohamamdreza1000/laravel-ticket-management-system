<?php

namespace Tests\Feature\Functionality;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('functionality')]
class PostsTest extends TestCase
{
    public function testCreateAPost(): void
    {
        $content = 'رنگ سبز نماد طبیعت، رشد و آرامش است.';

        $this->actingAs($this->normalUser)
            ->post(route('posts.store', ['ticket' => $this->openTicket,]), compact('content'))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('posts', compact('content'));

        $this->actingAs($this->normalUser)
            ->get(route('tickets.show', ['ticket' => $this->openTicket,]))
            ->assertSee($content);
    }

    public function testUpdateAPost(): void
    {
        $content = 'رنگ قهوه‌ای نماد ثبات، سادگی و ارتباط با زمین است.';

        $this->actingAs($this->normalUser)
            ->patch(
                route(
                    'posts.update',
                    ['post' => [$this->openTicketFirstPost, $this->openTicketSecondPost][rand(0, 1)]]
                ),
                compact('content')
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('posts', compact('content'));

        $this->actingAs($this->normalUser)
            ->get(route('tickets.show', ['ticket' => $this->openTicket,]))
            ->assertSee($content);
    }

    public function testDeleteAPost(): void
    {
        $item = $this->openTicketSecondPost;

        $this->actingAs($this->normalUser)->delete(route('posts.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('posts', ['content' => $item->content,]);

        $this->actingAs($this->adminUser)
            ->get(route('tickets.show', ['ticket' => $this->openTicket,]))
            ->assertDontSee($item->content);
    }
}
