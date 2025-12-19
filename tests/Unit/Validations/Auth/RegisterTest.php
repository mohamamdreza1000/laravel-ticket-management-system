<?php

namespace Tests\Unit\Validations\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Auth\RegisterController;

#[Group('validation')]
class RegisterTest extends TestCase
{
    protected array $emailOnlyRule;
    protected array $fullNameOnlyRule;
    protected array $passwordOnlyRule;

    public function setUp(): void
    {
        parent::setUp();

        $this->emailOnlyRule = array_intersect_key(RegisterController::getRules(), ['email' => true,]);
        $this->fullNameOnlyRule = array_intersect_key(RegisterController::getRules(), ['full_name' => true,]);
        $this->passwordOnlyRule = array_intersect_key(RegisterController::getRules(), ['password' => true,]);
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

    public function testEmailCannotBeOver255Chars(): void
    {
        $domainPart = '@new.com';

        $this->assertTrue(
            Validator::make(
                ['email' => str_repeat('a', 255 - mb_strlen($domainPart) + 1) . $domainPart,],
                $this->emailOnlyRule
            )->fails()
        );
    }

    public function testEmailCannotBeExisting(): void
    {
        $this->assertTrue(Validator::make(['email' => 'test@example.com',], $this->emailOnlyRule)->fails());
    }

    public function testEmailCanBeNonExisting(): void
    {
        $this->assertTrue(Validator::make(['email' => 'test@new.com',], $this->emailOnlyRule)->passes());
    }

    public function testFullNameCannotBeEmptyString(): void
    {
        $this->assertTrue(Validator::make(['full_name' => '',], $this->fullNameOnlyRule)->fails());
    }

    public function testFullNameCannotBeNull(): void
    {
        $this->assertTrue(Validator::make(['full_name' => null,], $this->fullNameOnlyRule)->fails());
    }

    public function testFullNameCannotBeBoolean(): void
    {
        $this->assertTrue(Validator::make(['full_name' => false,], $this->fullNameOnlyRule)->fails());
    }

    public function testFullNameCannotBeArray(): void
    {
        $this->assertTrue(Validator::make(['full_name' => ['صمد',]], $this->fullNameOnlyRule)->fails());
    }

    public function testFullNameCannotHaveEnglishChars(): void
    {
        $this->assertTrue(Validator::make(['full_name' => str_repeat('a', 10)], $this->fullNameOnlyRule)->fails());
    }

    public function testFullNameCannotBeOver255Chars(): void
    {
        $this->assertTrue(Validator::make(['full_name' => str_repeat('آ', 256),], $this->fullNameOnlyRule)->fails());
    }

    public function testFullNameCanBe255Chars(): void
    {
        $this->assertTrue(Validator::make(['full_name' => str_repeat('آ', 255),], $this->fullNameOnlyRule)->passes());
    }

    public function testFullNameCannotBeLessThan3Chars(): void
    {
        $this->assertTrue(Validator::make(['full_name' => str_repeat('آ', 2),], $this->fullNameOnlyRule)->fails());
    }

    public function testFullNameCanBe3Chars(): void
    {
        $this->assertTrue(Validator::make(['full_name' => str_repeat('آ', 3),], $this->fullNameOnlyRule)->passes());
    }

    public function testPasswordCannotBeEmptyString(): void
    {
        $this->assertTrue(
            Validator::make(['password' => '', 'password_confirmation' => '',], $this->passwordOnlyRule)->fails()
        );
    }

    public function testPasswordCannotBeNull(): void
    {
        $this->assertTrue(
            Validator::make(['password' => null, 'password_confirmation' => null,], $this->passwordOnlyRule)->fails()
        );
    }

    public function testPasswordCannotBeBoolean(): void
    {
        $this->assertTrue(
            Validator::make(['password' => false, 'password_confirmation' => false,], $this->passwordOnlyRule)->fails()
        );
    }

    public function testPasswordCannotBeArray(): void
    {
        $this->assertTrue(
            Validator::make(
                ['password' => ['1234qweR#',], 'password_confirmation' => ['1234qweR#',],],
                $this->passwordOnlyRule
            )->fails()
        );
    }

    public function testPasswordCannotBeWeak(): void
    {
        $this->assertTrue(
            Validator::make(
                ['password' => '1234', 'password_confirmation' => '1234',],
                $this->passwordOnlyRule
            )->fails()
        );
    }

    public function testPasswordConfirmationCannotBeEmptyString(): void
    {
        $this->assertTrue(
            Validator::make(
                ['password' => '1235qweR#', 'password_confirmation' => '',],
                $this->passwordOnlyRule
            )->fails()
        );
    }

    public function testPasswordCanBeStrong(): void
    {
        $this->assertTrue(
            Validator::make(
                ['password' => '1235qweR#', 'password_confirmation' => '1235qweR#',],
                $this->passwordOnlyRule
            )->passes()
        );
    }
}
