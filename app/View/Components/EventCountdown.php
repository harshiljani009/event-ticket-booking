<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Carbon\Carbon;

class EventCountdown extends Component
{
    public $eventDate;

    /**
     * Create a new component instance.
     */
    public function __construct($eventDate)
    {
        $this->eventDate = $eventDate;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.event-countdown');
    }
}
