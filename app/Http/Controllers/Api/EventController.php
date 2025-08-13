<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Http\Resources\EventResource;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category', 'performers')->get();
        return EventResource::collection($events);
    }

    public function show(Event $event)
    {
        $event->load('category', 'performers');
        return new EventResource($event);
    }
}
