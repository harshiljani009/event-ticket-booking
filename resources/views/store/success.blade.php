@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6 text-center">
    <h1 class="text-3xl font-bold mb-4 text-green-600">Payment Successful!</h1>
    <p class="text-gray-700 mb-4">
        Thank you, {{ auth()->user()->name }}. Your order has been placed successfully.
    </p>

    <p class="text-gray-700 mb-4">
        You will receive an email confirmation at <strong>{{ auth()->user()->email }}</strong>.
    </p>

    <div class="mt-6">
        <a href="{{ route('store.index') }}" 
           class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Continue Shopping
        </a>
        <a href="{{ route('home') }}" 
           class="ml-4 px-6 py-2 bg-gray-600 text-white bg-indigo-600 text-white rounded hover:bg-gray-700">
            Back to Events
        </a>
    </div>
</div>
@endsection
