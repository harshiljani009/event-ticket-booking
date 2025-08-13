@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6 text-center">
    <h1 class="text-2xl font-bold mb-4 text-green-600">Payment Successful!</h1>
    <p>Thank you for purchasing tickets for the event.</p>
    <a href="{{ route('home') }}" class="mt-4 inline-block px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
        Back to Events
    </a>
</div>
@endsection
