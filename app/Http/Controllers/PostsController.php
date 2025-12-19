<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Helpers\Guard;
use App\Models\Ticket;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostsController extends Controller
{
    use AuthorizesRequests;

    /**
     * Get rules required for validation.
     */
    public static function getRules(): array
    {
        return [
            'content'   =>  [
                'required',
                'string',
                'min:10',
                'max:4000',
            ],
            'user_id'   =>  [
                'required',
                'integer',
                'exists:users,id',
            ],
            'ticket_id'   =>  [
                'required',
                'integer',
                'exists:tickets,id',
            ],
        ];
    }

    /**
     * Apply authorization.
     */
    public function __construct()
    {
        $this->authorizeResource(Post::class, 'post');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        return view('posts.edit', compact('post'), ['rules' => self::getRules(),]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $ticket = $post->ticket;

        $post->delete();

        return redirect()->route('tickets.show', $ticket)
            ->with('success', __('the_operation_was_completed_successfully'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $ticket = is_object(request()->route('ticket')) ?
            request()->route('ticket') :
            Ticket::find(intval(request()->route('ticket')));

        $request->merge(
            [
                'user_id'   =>  auth()->guard()->id(),
                'ticket_id' =>  $ticket->id,
            ]
        );

        $data = $request->validate(self::getRules());
        $data['content'] = Guard::sanitizePostContent($data['content']);

        $post = Post::create($data);

        return redirect()->to(route('tickets.show', $ticket) . '#post-' . $post->id)
            ->with('success', __('the_operation_was_completed_successfully'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $ticket = $post->ticket;

        $request->merge(
            [
                'user_id'   =>  $post->user->id,
                'ticket_id' =>  $ticket->id,
            ]
        );

        $data = $request->validate(self::getRules());
        $data['content'] = Guard::sanitizePostContent($data['content']);

        $post->update($data);

        return redirect()->to(route('tickets.show', compact('ticket')) . '#post-' . $post->id)
            ->with('success', __('the_operation_was_completed_successfully'));
    }
}
