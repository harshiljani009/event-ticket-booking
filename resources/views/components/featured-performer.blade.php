<div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-xl transition p-4 flex flex-col items-center text-center">
    <img src="{{ asset('images/performers/' . $performer->image) }}" 
         alt="{{ $performer->name }}" class="w-32 h-32 object-cover rounded-full mb-3">
    <h3 class="text-lg font-semibold">{{ $performer->name }}</h3>
    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($performer->bio, 100) }}</p>
</div>