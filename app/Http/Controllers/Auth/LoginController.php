<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Guard;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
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
            ],
            'password'  => [
                'required',
                'string',
            ],
        ];
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        auth()->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('home'));
    }

    /**
     * Display the login view.
     */
    public function show(): View
    {
        return view('auth.login', ['rules' => self::getRules(),]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function perform(Request $request): RedirectResponse
    {
        $credentials = $request->validate(self::getRules());
        $remember = $request->filled('remember');

        if (auth()->guard()->attempt($credentials, $remember) === true) {
            $request->session()->regenerate();

            $user = auth()->guard()->user();

            if ($user->hasVerifiedEmail() === false) {
                // for resending email verification purpose
                $request->session()->put('unverified_user_id', $user->id);

                // log them out since not verified
                auth()->guard()->logout();

                return Guard::showVerificationMessage($request, $user);
            }

            return redirect()->route('home');
        }

        return redirect()->route('login.show')
            ->withInput($request->only('email', 'remember'))
            ->withErrors(__('the_email_address_or_password_is_incorrect'));
    }
}
