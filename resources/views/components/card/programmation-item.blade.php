@props(['programmation'])
<article class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-200 transition-transform duration-300 transform hover:-translate-y-1 hover:shadow-2xl">
    <div class="relative">
        <img src="{{ asset($programmation->image) }}"
             alt="{{ $programmation->title }}"
             class="w-full h-56 object-cover">
    </div>
    <div class="p-6">
        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($programmation->date)->format('d F Y') }}</p>
        <h3 class="text-xl font-semibold mt-2">{{ $programmation->title }}</h3>
        <p class="mt-4 text-gray-600 line-clamp-3">{{ Str::limit($programmation->description, 100) }}</p>
    </div>
</article>
