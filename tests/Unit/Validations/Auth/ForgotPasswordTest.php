<?php

namespace Tests\Unit\Validations\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Auth\ForgotPasswordController;

#[Group('validation')]
class ForgotPasswordTest extends TestCase
{
    protected array $emailOnlyRule;

    public function setUp(): void
    {
        parent::setUp();

        $this->emailOnlyRule = ForgotPasswordController::getRules();
    }

    public function testEmailCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['email' => '',], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeEmptyNull(): void
    {
        $this->assertTrue(Validator::make(['email' => null,], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeBoolean(): void
    {
        $this->assertTrue(Validator::make(['email' => false,], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['email' => ['test@example.com',]], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeNonExisting(): void
    {
        $this->assertTrue(Validator::make(['email' => 'new@gmail.com',], $this->emailOnlyRule)->fails());
    }

    public function testEmailCanBeExisting(): void
    {
        $this->assertTrue(Validator::make(['email' => 'test@example.com',], $this->emailOnlyRule)->passes());
    }
}
