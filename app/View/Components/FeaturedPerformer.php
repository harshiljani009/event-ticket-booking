<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FeaturedPerformer extends Component
{
    public $performer;

    /**
     * Create a new component instance.
     */
    public function __construct($performer)
    {
        $this->performer = $performer;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.featured-performer');
    }
}
