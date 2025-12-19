<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can create models. (create, store)
     */
    public function create(): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model. (destroy)
     */
    public function delete(User $currentUser, User $user): bool
    {
        return boolval($currentUser->is_admin) === true || $user->id === $currentUser->id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model. (edit, update)
     */
    public function update(User $currentUser): bool
    {
        return boolval($currentUser->is_admin) === true;
    }

    /**
     * Determine whether the user can view the model. (show)
     */
    public function view(User $currentUser, User $user): bool
    {
        // I would like admin profiles to always be visible.
        return boolval($currentUser->is_admin) === true ||
            boolval($user->is_admin) === true ||
            $user->id === $currentUser->id;
    }

    /**
     * Determine whether the user can view any models. (index)
     */
    public function viewAny(User $currentUser): bool
    {
        return boolval($currentUser->is_admin) === true;
    }

    /**
     * Determine whether the user can vew tickets index.
     */
    public function viewTickets(User $currentUser): bool
    {
        return boolval($currentUser->is_admin) === true;
    }
}
