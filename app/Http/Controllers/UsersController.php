<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\RegisterController;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UsersController extends Controller
{
    use AuthorizesRequests;

    /**
     * Get rules required for validation.
     */
    public static function getRules(): array
    {
        return array_intersect_key(RegisterController::getRules(), ['full_name' => true,]) + [
            'is_admin'  =>  [
                'sometimes',
                'filled',
                'boolean',
            ],
        ];
    }

    /**
     * Apply authorization.
     */
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $user->delete();

        if ($user->id === auth()->guard()->id()) {
            auth()->guard()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('home')->with('success', __('the_operation_was_completed_successfully'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'), ['rules' => self::getRules()]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $users = User::orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(15);

        return view('users.index', compact('users'));
    }

    /**
     * Display a listing of tickets for a given user.
     */
    public function indexTickets(User $user): View
    {
        $this->authorize('viewTickets', $user);

        $tickets = Ticket::where('user_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')->paginate(15);

        return view('tickets.index', compact('tickets', 'user'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): View
    {
        return view('users.show', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate(self::getRules());
        $data['is_admin'] = $request->boolean('is_admin');

        $user->update($data);

        return redirect()->route('users.show', $user)->with('success', __('the_operation_was_completed_successfully'));
    }
}
