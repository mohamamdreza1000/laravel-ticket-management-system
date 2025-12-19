<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Helpers\Guard;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketsController extends Controller
{
    use AuthorizesRequests;

    /**
     * Get rules required for validation.
     */
    public static function getRules(): array
    {
        return [
            'title'         =>  [
                'required',
                'string',
                'min:6',
                'max:255',
            ],
            'status'        =>  [
                'required',
                'in:open,in_progress,closed',
            ],
            'user_id'       =>  [
                'required',
                'integer',
                'exists:users,id',
            ],
            'category_id'   =>  [
                'required',
                'integer',
                'exists:categories,id',
            ],
        ];
    }

    /**
     * Apply authorization.
     */
    public function __construct()
    {
        $this->authorizeResource(Ticket::class, 'ticket');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::all();

        return view(
            'tickets.create',
            compact('categories'),
            ['rules' => self::getRules() + PostsController::getRules(),]
        );
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', __('the_operation_was_completed_successfully'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket): View
    {
        $categories = Category::all();

        return view('tickets.edit', compact('ticket', 'categories'), ['rules' => self::getRules(),]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tickets = Ticket::orderBy('updated_at', 'desc')->orderBy('id', 'desc')->paginate(15);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'), ['rules' => PostsController::getRules(),]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['user_id' => auth()->guard()->id(), 'status' => 'open',]);
        $data = $request->validate(self::getRules());

        $ticket = Ticket::create($data);

        $request->merge(['ticket_id' => $ticket->id,]);

        $data = Validator::make($request->except(['title', 'category_id',]), PostsController::getRules())->validate();
        $data['content'] = Guard::sanitizePostContent($data['content']);

        Post::create($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', __('the_operation_was_completed_successfully'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $request->merge(['user_id' => $ticket->user->id,]);

        $data = $request->validate(self::getRules());

        $ticket->update($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', __('the_operation_was_completed_successfully'));
    }
}
