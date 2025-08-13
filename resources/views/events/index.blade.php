@extends('layouts.main')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Upcoming Events</h1>

    <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-6">
        @foreach($events as $event)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition">
                <img src="{{ asset(config('filesystems.event_image_path') . $event->image) }}" alt="{{ $event->name }}" class="w-full h-48 object-cover">

                <div class="p-4">
                    <h2 class="text-xl font-semibold">{{ $event->name }}</h2>
                    <p class="text-gray-600 text-sm mt-1">
                        📅 {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }} <br>
                        ⏰ {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }} <br>
                        📍 {{ $event->venue }}
                    </p>
                    <a href="{{ route('events.show', $event->id) }}" 
                       class="inline-block mt-3 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        View Details
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Featured Performers -->
    @if(isset($performers) && $performers->count() > 0)
        <h2 class="text-3xl font-bold mt-12 mb-6">Featured Performers</h2>

        <div class="grid md:grid-cols-5 sm:grid-cols-2 grid-cols-1 gap-6">
            @foreach($performers as $performer)
                <x-featured-performer :performer="$performer" />
            @endforeach
        </div>
    @endif

@endsection
