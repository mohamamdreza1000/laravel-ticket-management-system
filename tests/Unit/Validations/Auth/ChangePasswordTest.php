<?php

namespace Tests\Unit\Validations\Auth;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Auth\ChangePasswordController;

#[Group('validation')]
class ChangePasswordTest extends TestCase
{
    protected array $rules;

    public function setUp(): void
    {
        parent::setUp();

        auth()->guard()->login($this->normalUser);

        $this->rules = ChangePasswordController::getRules();
    }

    public function testCurrentPasswordCannotBeEmptyString(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '', 'password' => '1234qweR#', 'password_confirmation' => '1234qweR#',],
                $this->rules
            )->fails()
        );
    }

    public function testCurrentPasswordCannotBeTheSame(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '1234qweR#', 'password' => '1234qweR#', 'password_confirmation' => '1234qweR#',],
                $this->rules
            )->fails()
        );
    }

    public function testNewPasswordCannotBeEmptyString(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '1234qweR#', 'password' => '', 'password_confirmation' => '',],
                $this->rules
            )->fails()
        );
    }

    public function testNewPasswordCannotBeNull(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '1234qweR#', 'password' => null, 'password_confirmation' => null,],
                $this->rules
            )->fails()
        );
    }

    public function testNewPasswordCannotBeBoolean(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '1234qweR#', 'password' => false, 'password_confirmation' => false,],
                $this->rules
            )->fails()
        );
    }

    public function testNewPasswordCannotBeArray(): void
    {
        $this->assertTrue(
            Validator::make(
                [
                    'current_password'      =>  '1234qweR#',
                    'password'              =>  ['1234qweR#',],
                    'password_confirmation' =>  ['1234qweR#',],
                ],
                $this->rules
            )->fails()
        );
    }

    public function testNewPasswordCannotBeWeak(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '1234qweR#', 'password' => '1234', 'password_confirmation' => '1234',],
                $this->rules
            )->fails()
        );
    }

    public function testPasswordConfirmationCannotBeEmptyString(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '1234qweR#', 'password' => '1235qweR#', 'password_confirmation' => '',],
                $this->rules
            )->fails()
        );
    }

    public function testNewPasswordCanBeStrong(): void
    {
        $this->assertTrue(
            Validator::make(
                ['current_password' => '1234qweR#', 'password' => '1235qweR#', 'password_confirmation' => '1235qweR#',],
                $this->rules
            )->passes()
        );
    }
}
