<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class DeleteButton extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public string $route, public string $text, public bool $isSmall = true)
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.delete-button');
    }
}
