@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Purchase - {{ $product->name }}</h1>

    <img src="{{ $product->images->first() ? asset('images/merchandise/' . $product->images->first()->image) : asset('images/merchandise/default.png') }}" 
         alt="{{ $product->name }}" class="w-full h-64 object-cover mb-4">

    <form action="{{ route('store.checkout.process') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Quantity:</label>
            <input type="number" name="quantity" min="1" max="10" value="1"
                   class="w-full border rounded px-3 py-2">
        </div>

        @if($product->size)
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Size:</label>
            <select name="size" class="w-full border rounded px-3 py-2" required>
                <option value="S">S</option>
                <option value="M">M</option>
                <option value="L">L</option>
                <option value="XL">XL</option>
            </select>
        </div>
        @endif

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Discount Code (Optional):</label>
            <input type="text" name="discount_code" class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Name:</label>
            <input type="text" name="name" value="{{ Auth::user()->name }}" required
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Email:</label>
            <input type="email" name="email" value="{{ Auth::user()->email }}" required
                   class="w-full border rounded px-3 py-2">
        </div>

        <button type="submit" 
                class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Proceed to Payment
        </button>
    </form>
</div>
@endsection
