<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;

class VerifyController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function perform(Request $request, int $id): RedirectResponse
    {
        unset($request);

        // Find the user
        $user = User::find($id);

        if ($user !== null && $user->hasVerifiedEmail() === false) {
            // Mark as verified
            $user->markEmailAsVerified();
            // Does nothing by default.
            event(new Verified($user));
            // Optionally log in the user automatically
            auth()->guard()->login($user);

            return redirect()->route('home')->with('success', __('your_email_address_has_been_successfully_verified'));
        }

        return redirect()->route('home')->withErrors(__('this_link_is_invalid_or_has_expired'));
    }

    /**
     * Send a new email verification notification.
     */
    public function resend(Request $request): RedirectResponse
    {
        if (($userid = $request->session()->get('unverified_user_id')) !== null) {
            $user = User::find($userid);

            if ($user !== null && $user->hasVerifiedEmail() === false) {
                $user->sendEmailVerificationNotification();
                $request->session()->forget('unverified_user_id');
            }

            return redirect()->route('home')->with('success', __('the_email_verification_has_been_resent'));
        }

        return redirect()->route('home');
    }
}
