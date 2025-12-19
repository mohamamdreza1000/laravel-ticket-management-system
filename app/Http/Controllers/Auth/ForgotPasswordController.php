<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

class ForgotPasswordController extends Controller
{
    /**
     * Get rules required for validation.
     */
    public static function getRules(): array
    {
        return [
            'email'     =>  [
                'required',
                'email',
                'exists:users,email',
            ],
        ];
    }

    /**
     * Perform reset password
     */
    public function perform(Request $request, int $id, string $token): RedirectResponse
    {
        unset($request);

        // Find the user
        $user = User::find($id);

        // Check if the token is valid
        if ($user !== null && Password::tokenExists($user, $token) === true) {
            // Delete token
            Password::deleteToken($user);

            // Set new password
            $user->password = Hash::make('1234qweR#');
            $user->save();
            // Does nothing by default.
            event(new PasswordReset($user));

            return redirect()->route('home')->with(
                'success',
                __('your_new_password_is') .
                ' <span class="ltr is-inline-block has-text-weight-bold">1234qweR#</span> ' .
                __('please_change_it_as_soon_as_possible')
            );
        }

        return redirect()->route('home')->withErrors(__('this_link_is_invalid_or_has_expired'));
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate(
            self::getRules(),
            [
                'email.exists'  =>  __('no_user_was_found_with_the_provided_email_address'),
            ]
        );

        Password::sendResetLink(['email' => $data['email'],]);

        return redirect()->route('home')->with(
            'success',
            __('the_password_reset_link_has_been_sent_to_the_provided_email_address')
        );
    }

    /**
     * Display the password reset link request view.
     */
    public function show(): View
    {
        return view('auth.forgot-password', ['rules' => self::getRules(),]);
    }
}
