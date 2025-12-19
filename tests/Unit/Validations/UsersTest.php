<?php

namespace Tests\Unit\Validations;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\UsersController;

#[Group('validation')]
class UsersTest extends TestCase
{
    protected array $isAdminOnlyRule;

    public function setUp(): void
    {
        parent::setUp();

        $this->isAdminOnlyRule = array_intersect_key(UsersController::getRules(), ['is_admin' => true,]);
    }

    public function testIsAdminCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['is_admin' => '',], $this->isAdminOnlyRule)->fails());
    }

    public function testIsAdminCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['is_admin' => null,], $this->isAdminOnlyRule)->fails());
    }

    public function testIsAdminCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['is_admin' => [false,],], $this->isAdminOnlyRule)->fails());
    }

    public function testIsAdminCanBeTrue(): void
    {
        $this->assertTrue(Validator::make(['is_admin' => true,], $this->isAdminOnlyRule)->passes());
    }

    public function testIsAdminCanBeOne(): void
    {
        $this->assertTrue(Validator::make(['is_admin' => 1,], $this->isAdminOnlyRule)->passes());
    }

    public function testIsAdminCanBeFalse(): void
    {
        $this->assertTrue(Validator::make(['is_admin' => false,], $this->isAdminOnlyRule)->passes());
    }
}
