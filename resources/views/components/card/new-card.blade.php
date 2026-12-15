@foreach($news as $article)
    <div class="card bg-white shadow-lg rounded-lg overflow-hidden transform transition hover:scale-105 group">
        <div class="relative">
            <img src="{{ asset('images/news/' . $article->image) }}"
                 alt="Image pour l'article {{ $article->title }}"
                 class="absolute right-0 grayscale group-hover:grayscale-0 scale-110 group-hover:scale-125 transition duration-200 ease-linear w-full h-48 object-cover">
        </div>

        <div class="p-4">
            <p class="text-gray-500 text-sm mb-1">{{ $article->created_at->format('d M Y') }}</p>
            <h2 class="text-lg font-semibold mb-2">{{ $article->title }}</h2>
            <p class="text-gray-700 mb-4">{{ Str::limit($article->text, 100) }}</p>
            <a href="{{ route('news.show', $article->id) }}" class="text-blue-600 hover:underline">
                Voir l'actualité &rarr;
            </a>
        </div>
    </div>
@endforeach
