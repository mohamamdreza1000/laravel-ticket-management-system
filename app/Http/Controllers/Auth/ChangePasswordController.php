<?php

namespace App\Http\Controllers\Auth;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Auth\RegisterController;

class ChangePasswordController extends Controller
{
    /**
     * Get rules required for validation.
     */
    public static function getRules(): array
    {
        $rules = array_intersect_key(RegisterController::getRules(), ['password' => true,]);
        $rules['password'][] = 'different:current_password';

        return [
            'current_password'  =>  [
                'required',
                'current_password',
            ],
        ] + $rules;
    }

    /**
     * Perform change password
     */
    public function perform(Request $request): RedirectResponse
    {
        $data = $request->validate(
            self::getRules(),
            [
                'current_password.current_password' =>  __('the_current_password_is_wrong'),
                'password.different'                =>  __('the_new_password_and_the_current_one_cannot_be_the_same'),
            ]
        );

        auth()->guard()->user()->update($data);
        auth()->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('the_operation_was_completed_successfully'));
    }

    /**
     * Display the change password request view.
     */
    public function show(): View
    {
        return view('auth.change-password', ['rules' => self::getRules()]);
    }
}
