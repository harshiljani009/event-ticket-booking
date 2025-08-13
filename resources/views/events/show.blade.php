@extends('layouts.main')

@section('content')
<div class="mb-4">
    <x-event-countdown :event-date="$event->date" />
</div>

<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
    <!-- Event Image -->
    <img src="{{ asset(config('filesystems.event_image_path') . $event->image) }}" 
         alt="{{ $event->name }}" class="w-full h-96 object-cover">

    <div class="p-6">
        <!-- Event Info -->
        <h1 class="text-3xl font-bold mb-4">{{ $event->name }}</h1>

        <p class="text-gray-700 mb-2">
            📅 <strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
        </p>
        <p class="text-gray-700 mb-2">
            ⏰ <strong>Time:</strong> {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}
        </p>
        <p class="text-gray-700 mb-2">
            📍 <strong>Venue:</strong> {{ $event->venue }}
        </p>
        <p class="text-gray-700 mb-4">
            🎵 <strong>Category:</strong> {{ $event->category->name }}
        </p>

        <!-- Performers -->
        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Performers</h2>
            <ul class="list-disc list-inside text-gray-700">
                @foreach($event->performers as $performer)
                    <li>{{ $performer->name }}</li>
                @endforeach
            </ul>
        </div>

        <!-- Top Tracks -->
        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Top Tracks (Coming Soon)</h2>
            @foreach($event->performers as $performer)
                <h3><strong>{{ $performer->name }} </strong></h3> 
                @if(isset($performerTracks[$performer->id]) && count($performerTracks[$performer->id]))
                    <ul>
                        @foreach($performerTracks[$performer->id] as $track)
                            <li>
                                <a href="{{ $track['external_urls']['spotify'] }}" target="_blank">
                                    {{ $track['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>No top tracks found</p>
                @endif
            @endforeach

            <!-- <p class="text-gray-600">This section will show top 10 songs from Spotify API for each performer.</p> -->
        </div>

        <!-- Purchase Ticket Button -->
        <div class="text-center">
            <a href="{{ route('checkout.page', $event->id) }}" method="POST"
               class="inline-block mt-4 px-6 py-3 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Purchase Ticket
            </a>
        </div>
    </div>
</div>
@endsection
