<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Helpers\Guard;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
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
                'max:255',
                'unique:users,email',
            ],
            'full_name' =>  [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:' . Guard::REGEX_PERSIAN_STRING_ONLY,
            ],
            'password'  => [
                'required',
                'string',
                'confirmed',
                'regex:' . Guard::REGEX_SAFE_PASSWORD,
            ],
        ];
    }

    /**
     * Handle an incoming register request.
     */
    public function perform(Request $request): RedirectResponse
    {
        $data = $request->validate(
            self::getRules(),
            [
                'email.unique'  =>  __('this_email_address_is_already_registered_on_the_website'),
            ]
        );
        // Sanitization
        $data['email'] = mb_strtolower($data['email']);
        $user = User::create($data);
        // Fire the Registered event (Currently holding $user->sendEmailVerificationNotification())
        event(new Registered($user));

        return Guard::showVerificationMessage($request, $user);
    }

    /**
     * Display the register view.
     */
    public function show(): View
    {
        return view('auth.register', ['rules' => self::getRules(),]);
    }
}
