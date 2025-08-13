@extends('layouts.main')

@section('content')
<h1 class="text-3xl font-bold mb-6">Merchandise Store</h1>

<div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-6">
    @foreach($products as $product)
        <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition">
            @if($product->images->first())
                <img src="{{ asset('images/merchandise/' . $product->images->first()->image) }}" 
                     alt="{{ $product->name }}" class="w-full h-48 object-cover">
            @else
                <img src="{{ asset('images/merchandise/default.png') }}" 
                     alt="{{ $product->name }}" class="w-full h-48 object-cover">
            @endif

            <div class="p-4">
                <h2 class="text-xl font-semibold">{{ $product->name }}</h2>
                <p class="text-gray-600 text-sm mt-1">
                    Type: {{ $product->type }} <br>
                    Size: {{ $product->size ?? '-' }} <br>
                    Price: ₹{{ number_format($product->price, 2) }}
                </p>
                <a href="{{ route('store.show', $product->id) }}" 
                   class="inline-block mt-3 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    View / Buy
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection
