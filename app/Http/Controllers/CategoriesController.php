<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoriesController extends Controller
{
    use AuthorizesRequests;

    /**
     * Get rules required for validation.
     */
    public static function getRules(): array
    {
        return [
            'title' =>  [
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * Apply authorization.
     */
    public function __construct()
    {
        $this->authorizeResource(Category::class, 'category');
    }

    /**
     * Show the form for editing the specified resources.
     */
    public function manage(): View
    {
        $this->authorize('update', Category::class);

        $categories = Category::all();

        return view('categories.manage', compact('categories'), ['rules' => self::getRules()]);
    }

    /**
     * Display a listing of tickets for a given category.
     */
    public function show(Category $category): View
    {
        $tickets = Ticket::where('category_id', $category->id)
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')->paginate(15);

        return view('tickets.index', compact('tickets', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateAll(Request $request): RedirectResponse
    {
        $this->authorize('update', Category::class);

        $rules = [];

        foreach ($request->all() as $key => $value) {
            unset($value);

            if (str_starts_with($key, 'title_')) {
                $rules[$key] = self::getRules()['title'];
            }
        }

        $data = $request->validate($rules);
        $categories = Category::all();

        foreach ($categories as $category) {
            if (isset($data['title_' . $category->id])) {
                $category->title = $data['title_' . $category->id];

                unset($data['title_' . $category->id]);
                $category->save();
            } else {
                $category->delete();
            }
        }

        foreach ($data as $newCategory) {
            Category::create(['title' => $newCategory,]);
        }

        return redirect()->route('categories.manage')->with('success', __('the_operation_was_completed_successfully'));
    }
}
