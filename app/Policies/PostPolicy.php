<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use App\Models\Ticket;

class PostPolicy
{
    /**
     * Determine whether the user can create models. (create, store)
     */
    public function create(User $currentUser): bool
    {
        $ticket = is_object(request()->route('ticket')) ?
            request()->route('ticket') :
            Ticket::find(intval(request()->route('ticket')));

        return (boolval($currentUser->is_admin) === true || $ticket?->user->id === $currentUser->id) &&
            $ticket?->status !== 'closed';
    }

    /**
     * Determine whether the user can delete the model. (destroy)
     */
    public function delete(User $currentUser, Post $post): bool
    {
        return (boolval($currentUser->is_admin) === true || $post->user->id === $currentUser->id) &&
            $post->ticket
                ->posts()
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->first()
                ?->isNot($post) === true &&
            $post->ticket->status !== 'closed';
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
    public function update(User $currentUser, Post $post): bool
    {
        return (boolval($currentUser->is_admin) === true || $post->user->id === $currentUser->id) &&
            $post->ticket->status !== 'closed';
    }

    /**
     * Determine whether the user can view the model. (show)
     */
    public function view(): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view any models. (index)
     */
    public function viewAny(): bool
    {
        return false;
    }
}
