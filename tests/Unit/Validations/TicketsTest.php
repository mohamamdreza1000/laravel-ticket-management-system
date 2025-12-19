<?php

namespace Tests\Unit\Validations;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\TicketsController;

#[Group('validation')]
class TicketsTest extends TestCase
{
    protected array $titleOnlyRule;
    protected array $statusOnlyRule;
    protected array $userIdOnlyRule;
    protected array $categoryIdOnlyRule;

    public function setUp(): void
    {
        parent::setUp();

        $this->titleOnlyRule = array_intersect_key(TicketsController::getRules(), ['title' => true,]);
        $this->statusOnlyRule = array_intersect_key(TicketsController::getRules(), ['status' => true,]);
        $this->userIdOnlyRule = array_intersect_key(TicketsController::getRules(), ['user_id' => true,]);
        $this->categoryIdOnlyRule = array_intersect_key(TicketsController::getRules(), ['category_id' => true,]);
    }

    public function testTitleCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['title' => '',], $this->titleOnlyRule)->fails());
    }

    public function testTitleCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['title' => null,], $this->titleOnlyRule)->fails());
    }

    public function testTitleCannotBeBoolean(): void
    {
        $this->assertTrue(Validator::make(['title' => false,], $this->titleOnlyRule)->fails());
    }

    public function testTitleCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['title' => ['Test',]], $this->titleOnlyRule)->fails());
    }

    public function testTitleCannotBeOver255Chars(): void
    {
        $this->assertTrue(Validator::make(['title' => str_repeat('a', 256),], $this->titleOnlyRule)->fails());
    }

    public function testTitleCanBe255Chars(): void
    {
        $this->assertTrue(Validator::make(['title' => str_repeat('a', 255),], $this->titleOnlyRule)->passes());
    }

    public function testTitleCannotBeLessThan6Chars(): void
    {
        $this->assertTrue(Validator::make(['title' => str_repeat('a', 5),], $this->titleOnlyRule)->fails());
    }

    public function testTitleCanBe6Chars(): void
    {
        $this->assertTrue(Validator::make(['title' => str_repeat('a', 6),], $this->titleOnlyRule)->passes());
    }

    public function testStatusCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['status' => '',], $this->statusOnlyRule)->fails());
    }

    public function testStatusCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['status' => null,], $this->statusOnlyRule)->fails());
    }

    public function testStatusCannotBeBoolean(): void
    {
        $this->assertTrue(Validator::make(['status' => false,], $this->statusOnlyRule)->fails());
    }

    public function testStatusCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['status' => ['Test',]], $this->statusOnlyRule)->fails());
    }

    public function testStatusCannotBeNonExisting(): void
    {
        $this->assertTrue(Validator::make(['status' => 'test',], $this->statusOnlyRule)->fails());
    }

    public function testStatusCanBeExisting(): void
    {
        $this->assertTrue(Validator::make(['status' => 'in_progress',], $this->statusOnlyRule)->passes());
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

    public function testCategoryIdCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['category_id' => '',], $this->categoryIdOnlyRule)->fails());
    }

    public function testCategoryIdCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['category_id' => null,], $this->categoryIdOnlyRule)->fails());
    }

    public function testCategoryIdCannotBeNonExisting(): void
    {
        $this->assertTrue(
            Validator::make(['category_id' => rand($this->category->id + 2, 999),], $this->categoryIdOnlyRule)->fails()
        );
    }

    public function testCategoryIdCanBeExisting(): void
    {
        $this->assertTrue(
            Validator::make(['category_id' => $this->category->id,], $this->categoryIdOnlyRule)->passes()
        );
    }
}
