@props([
    'news'
])

<div class="flex flex-col justify-center max-w-[1600px] min-h-screen m-auto px-4 py-28">

    <header>
        <x-text.h2>
            Nos dernières actualités
        </x-text.h2>
    </header>

    <div class="w-full grid justify-center gap-12 grid-cols-1 my-20 md:grid-cols-2 lg:grid-cols-3 bg-white p-8">
        @foreach ($news as $article)
            <article class="group lg:hover:scale-105 transition-all duration-150 ease-linear">
                {{-- IMAGE --}}
                <div class="h-[200px] rounded-sm overflow-hidden">
                    <a href="{{ route('news.show', $article->id) }}">
                        <img src="{{ asset('images/news/'. $article->image) }}" alt="{{ $article->title }}"
                            loading="lazy" decoding="async"
                            class="object-cover w-full h-full">
                    </a>
                </div>

                {{-- TEXTES --}}
                <div class="my-4">
                    <time datetime="2024-02-10" class="opacity-70">
                        {{ $article->formatted_date }}
                    </time>

                    <a href="{{ route('news.show', $article->id) }}">
                        <x-text.h3>
                            {{ $article->title }}
                        </x-text.h3>
                    </a>

                    <div class="mt-4">
                        <x-text.paragraphe>
                            {{ Str::limit($article->text, 150) }}
                        </x-text.paragraphe>
                    </div>
                </div>

                {{-- LIEN --}}
                <div>
                    <a href="{{ route('news.show', $article->id) }}" class="flex flex-row items-center space-x-3 text-xl">
                        <span
                            class="underline underline-offset-8 font-medium lg:no-underline lg:group-hover:underline transition-all duration-300 ease-linear">
                            Voir plus
                        </span>

                        <span
                            class="material-symbols-rounded rotate-90 lg:rotate-180 lg:group-hover:rotate-90 transition-transform duration-150 ease-linear">
                            arrow_downward
                        </span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    {{-- CALL TO ACTION --}}
    <div class="flex flex-col items-center lg:items-start">
        <x-link.call-to-action route="{{ route('news.index') }}">
            Voir toutes nos actualités
        </x-link.call-to-action>
    </div>

</div>
