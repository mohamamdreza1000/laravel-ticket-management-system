<?php

namespace Tests\Unit\Validations\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Auth\LoginController;

#[Group('validation')]
class LoginTest extends TestCase
{
    protected array $emailOnlyRule;
    protected array $passwordOnlyRule;

    public function setUp(): void
    {
        parent::setUp();

        $this->emailOnlyRule = array_intersect_key(LoginController::getRules(), ['email' => true,]);
        $this->passwordOnlyRule = array_intersect_key(LoginController::getRules(), ['password' => true,]);
    }

    public function testEmailCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['email' => '',], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['email' => null,], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeBoolean(): void
    {
        $this->assertTrue(Validator::make(['email' => false,], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['email' => ['test@new.com',]], $this->emailOnlyRule)->fails());
    }

    public function testEmailCannotBeARandomString(): void
    {
        $this->assertTrue(
            Validator::make(
                [
                    'email' => substr(
                        str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'),
                        0,
                        10
                    ),
                ],
                $this->emailOnlyRule
            )->fails()
        );
    }

    public function testEmailCanBeEmail(): void
    {
        $this->assertTrue(Validator::make(['email' => 'test@new.com',], $this->emailOnlyRule)->passes());
    }

    public function testPasswordCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['password' => '',], $this->passwordOnlyRule)->fails());
    }

    public function testPasswordCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['password' => null,], $this->passwordOnlyRule)->fails());
    }

    public function testPasswordCannotBeBoolean(): void
    {
        $this->assertTrue(Validator::make(['password' => false,], $this->passwordOnlyRule)->fails());
    }

    public function testPasswordCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['password' => ['1234qweR#',]], $this->passwordOnlyRule)->fails());
    }

    public function testPasswordCanBeARandomString(): void
    {
        $this->assertTrue(
            Validator::make(
                [
                    'password' => substr(
                        str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()+=-_'),
                        0,
                        10
                    ),
                ],
                $this->passwordOnlyRule
            )->passes()
        );
    }
}
