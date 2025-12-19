<?php

namespace Tests\Unit\Validations;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\CategoriesController;

#[Group('validation')]
class CategoriesTest extends TestCase
{
    protected array $titleOnlyRule;

    public function setUp(): void
    {
        parent::setUp();

        $this->titleOnlyRule = array_intersect_key(CategoriesController::getRules(), ['title' => true,]);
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
        $this->assertTrue(
            Validator::make(['title' => str_repeat('a', 256),], $this->titleOnlyRule)->fails()
        );
    }

    public function testTitleCanBe255Chars(): void
    {
        $this->assertTrue(
            Validator::make(['title' => str_repeat('a', 255),], $this->titleOnlyRule)->passes()
        );
    }
}
