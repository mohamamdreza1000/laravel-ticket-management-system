<?php

namespace Tests\Unit\Validations;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\PostsController;

#[Group('validation')]
class PostsTest extends TestCase
{
    protected array $contentOnlyRule;
    protected array $userIdOnlyRule;
    protected array $ticketIdOnlyRule;

    public function setUp(): void
    {
        parent::setUp();

        $this->contentOnlyRule = array_intersect_key(PostsController::getRules(), ['content' => true,]);
        $this->userIdOnlyRule = array_intersect_key(PostsController::getRules(), ['user_id' => true,]);
        $this->ticketIdOnlyRule = array_intersect_key(PostsController::getRules(), ['ticket_id' => true,]);
    }

    public function testContentCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['content' => '',], $this->contentOnlyRule)->fails());
    }

    public function testContentCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['content' => null,], $this->contentOnlyRule)->fails());
    }

    public function testContentCannotBeBoolean(): void
    {
        $this->assertTrue(Validator::make(['content' => false,], $this->contentOnlyRule)->fails());
    }

    public function testContentCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['content' => ['Test',]], $this->contentOnlyRule)->fails());
    }

    public function testContentCannotBeOver4000Chars(): void
    {
        $this->assertTrue(Validator::make(['content' => str_repeat('a', 4001),], $this->contentOnlyRule)->fails());
    }

    public function testContentCanBe4000Chars(): void
    {
        $this->assertTrue(Validator::make(['content' => str_repeat('a', 4000),], $this->contentOnlyRule)->passes());
    }

    public function testContentCannotBeLessThan10Chars(): void
    {
        $this->assertTrue(Validator::make(['content' => str_repeat('a', 9),], $this->contentOnlyRule)->fails());
    }

    public function testContentCanBe10Chars(): void
    {
        $this->assertTrue(Validator::make(['content' => str_repeat('a', 10),], $this->contentOnlyRule)->passes());
    }

    public function testUserIdCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['user_id' => '',], $this->userIdOnlyRule)->fails());
    }

    public function testUserIdCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['user_id' => null,], $this->userIdOnlyRule)->fails());
    }

    public function testUserIdCannotBeNonExisting(): void
    {
        $this->assertTrue(
            Validator::make(['user_id' => rand($this->normalUser->id + 2, 999),], $this->userIdOnlyRule)->fails()
        );
    }

    public function testUserIdCanBeExisting(): void
    {
        $this->assertTrue(Validator::make(['user_id' => $this->normalUser->id,], $this->userIdOnlyRule)->passes());
    }

    public function testTicketIdCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['ticket_id' => '',], $this->ticketIdOnlyRule)->fails());
    }

    public function testTicketIdCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['ticket_id' => null,], $this->ticketIdOnlyRule)->fails());
    }

    public function testTicketIdCannotBeNonExisting(): void
    {
        $this->assertTrue(
            Validator::make(['ticket_id' => rand($this->openTicket->id + 2, 999),], $this->ticketIdOnlyRule)->fails()
        );
    }

    public function testTicketIdCanBeExisting(): void
    {
        $this->assertTrue(Validator::make(['ticket_id' => $this->openTicket->id,], $this->ticketIdOnlyRule)->passes());
    }
}
