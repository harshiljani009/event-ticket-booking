@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Checkout - {{ $event->name }}</h1>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <input type="hidden" name="event_id" value="{{ $event->id }}">

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Number of Tickets:</label>
            <input type="number" name="quantity" min="1" max="10" value="1"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Name:</label>
            <input type="text" name="name" value="{{ Auth::user()->name }}" required
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Email:</label>
            <input type="text" name="email" value="{{ Auth::user()->email }}" required
                   class="w-full border rounded px-3 py-2">
        </div>

        <button type="submit" 
                class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Proceed to Payment
        </button>
    </form>
</div>
@endsection
