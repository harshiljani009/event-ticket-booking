<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Performer;
use App\Services\SpotifyService;


class EventController extends Controller
{
    // Show all events
    public function index()
    {
        $events = Event::with('category', 'performers')->latest()->get();
        $performers = Performer::take(5)->get();

        return view('events.index', compact('events', 'performers'));
    }

    public function show(Event $event, SpotifyService $spotify)
    {
        $event->load('category', 'performers');
        $performerTracks = [];

        foreach ($event->performers as $performer) {
            $performerTracks[$performer->id] = $spotify->getArtistTopTracksByName($performer->name);
        }
        return view('events.show', compact('event', 'performerTracks'));
    }
}
